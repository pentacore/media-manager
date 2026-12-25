import type { ComputedRef, Ref } from 'vue';
import { computed, onUnmounted, ref } from 'vue';
import ActionRequestController from '@/actions/App/Http/Controllers/Actions/ActionRequestController';
import AIChatController from '@/actions/App/Http/Controllers/AI/ChatController';
import SubtitleAuditBatchController from '@/actions/App/Http/Controllers/AI/SubtitleAuditBatchController';
import {
    inferChosenLabels,
    toolRequestAnswer,
    toolRequestPick,
} from '@/components/ai/chatCards';
import type {
    ActionRequestCard,
    ChoicesCard,
    ToolRequestCard,
    AnsweredBy,
    ChatCard,
    ChatMessage,
    ChatMode,
    ChatOverride,
    ComposerSubmission,
    SubtitleAuditBatchCard,
    ToolGroupValue,
    TurnToolGroups,
    WorkflowProposal,
} from '@/components/ai/types';
import { useAiChat } from '@/composables/useAiChat';
import { ChatStreamError, useChatStream } from '@/composables/useChatStream';
import { BULK_MAX_ITEMS, submitBulk } from '@/lib/bulk';
import { csrfToken, jsonRequest } from '@/lib/http';
import type { BulkSummary } from '@/types';

export type UseChatTurnsOptions = {
    /** The panel's mode toggle; read when a turn is sent. */
    mode: Ref<ChatMode>;
    /** The model picker; a new conversation sends it with its first turn. */
    override: Ref<ChatOverride>;
    /** Who answers the next turn, shown under a reply until the server says. */
    answeredBy: ComputedRef<AnsweredBy | null>;
    /** Groups pinned in a new chat; sent with its first turn. */
    pinnedToolGroups?: Ref<ToolGroupValue[]>;
    /** Scrolls the panel's thread to its end once the DOM has updated. */
    scrollToBottom: () => Promise<void>;
};

export type UseChatTurnsReturn = {
    /** The thread; the panel fills it after `resetThread()` when it loads a conversation. */
    messages: Ref<ChatMessage[]>;
    /** A turn is in flight; a second send is ignored until it settles. */
    sending: Ref<boolean>;
    /** The last turn's (or the panel's load's) failure, shown in the composer. */
    error: Ref<string | null>;
    /** Index of the assistant message being streamed into, or null. */
    streamingIndex: Ref<number | null>;
    /** A streamed reply (not a blocking workflow continuation) is in flight. */
    canStop: ComputedRef<boolean>;
    /** The thread's last message when it is the assistant's, else null. */
    latestAssistant: ComputedRef<ChatMessage | null>;
    /** Ids of the action cards whose inline review is in flight. */
    reviewingActionIds: Ref<number[]>;
    /**
     * Empties the thread for another conversation. A turn still in flight
     * finishes on its own, without touching the thread shown now.
     */
    resetThread: () => void;
    /** Next `uid` (the thread's v-for key) for a message the panel loads. */
    messageUid: () => number;
    /** Re-marks a loaded choices card's pick from the reply that answered it. */
    inferChoices: () => void;
    /** Sends the composer's text and files as a streamed turn. */
    sendUserMessage: (submission: ComposerSubmission) => Promise<void>;
    /** Aborts the streamed turn in flight. */
    stopStreaming: () => void;
    /** Approves a proposed workflow as a blocking continuation turn. */
    approveWorkflow: (message: ChatMessage) => void;
    /** Declines a proposed workflow as a blocking continuation turn. */
    declineWorkflow: (message: ChatMessage) => void;
    /** Sends a choices card's picked labels as the user's answer. */
    choose: (message: ChatMessage, card: ChoicesCard, labels: string[]) => void;
    /** Answers the assistant's tool request: load the groups or decline. */
    answerToolRequest: (
        message: ChatMessage,
        card: ToolRequestCard,
        load: boolean,
    ) => void;
    /** Approves or rejects a queued action card through the bulk review. */
    reviewAction: (
        card: ActionRequestCard,
        action: 'approve' | 'reject',
    ) => Promise<void>;
    /** Approves or rejects every pending replacement of a subtitle audit batch at once. */
    reviewBatch: (
        card: SubtitleAuditBatchCard,
        action: 'approve' | 'reject',
    ) => Promise<void>;
};

/**
 * True when a bulk run did not start every id it was sent: some were skipped
 * (reviewed elsewhere first), failed, or are missing from the counts.
 */
function isPartialBulkRun(summary: BulkSummary, sent: number): boolean {
    return (
        summary.failed.length > 0 ||
        summary.skipped > 0 ||
        summary.started +
            summary.queued +
            summary.skipped +
            summary.failed.length !==
            sent
    );
}

/**
 * One chat panel's turns: the thread's messages, sending a turn (streamed, or
 * blocking for a workflow continuation), stopping it, approving or declining
 * a proposed workflow, answering a choices card and reviewing a queued action
 * or a subtitle audit batch inline. The stream in flight is aborted when the
 * panel unmounts (the assistant sheet closes). The active conversation is
 * `useAiChat()`'s, which the panel shares, so a turn that creates a
 * conversation makes it the panel's active one.
 */
export function useChatTurns({
    mode,
    override,
    answeredBy: effectiveAnsweredBy,
    pinnedToolGroups,
    scrollToBottom,
}: UseChatTurnsOptions): UseChatTurnsReturn {
    let nextMessageUid = 0;

    function messageUid(): number {
        return nextMessageUid++;
    }

    const {
        activeConversationId,
        setPendingStep,
        setActiveConversation,
        upsertConversation,
        refreshRecent,
    } = useAiChat();

    const { streamChat } = useChatStream();

    const messages = ref<ChatMessage[]>([]);
    const sending = ref(false);
    const error = ref<string | null>(null);
    const streamingIndex = ref<number | null>(null);

    /** Aborts the in-flight streamed turn; null when no stream is running. */
    let streamAbortController: AbortController | null = null;

    /** A streamed reply (not a blocking workflow continuation) is in flight. */
    const streaming = ref(false);
    const canStop = computed(() => sending.value && streaming.value);

    /** Bumped per thread, so a turn can tell the panel moved on from its own. */
    let thread = 0;

    function resetThread(): void {
        thread++;
        messages.value = [];
        streamingIndex.value = null;
        error.value = null;
        setPendingStep(null);
    }

    onUnmounted(() => {
        streamAbortController?.abort();
    });

    /**
     * The blocking JSON path used for workflow approve/decline continuations. The
     * SSE stream deliberately doesn't support continuations, so these keep posting
     * to send() and rendering the buffered response in one shot.
     */
    async function sendBlockingTurn(
        bodyMessage: string,
        extraBody: Record<string, unknown>,
    ): Promise<void> {
        const turnThread = thread;
        const response = await fetch(AIChatController.send.url(), {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({
                message: bodyMessage,
                conversation_id: activeConversationId.value,
                mode: mode.value,
                ...(activeConversationId.value === null
                    ? { override: override.value }
                    : {}),
                ...(activeConversationId.value === null &&
                pinnedToolGroups?.value.length
                    ? { pinned_tool_groups: pinnedToolGroups.value }
                    : {}),
                ...extraBody,
            }),
        });

        if (!response.ok) {
            const data = await response
                .json()
                .catch(() => ({}) as Record<string, unknown>);
            // `message` is the human-readable explanation (budget cap, rate
            // limit); `error` is either a short code or a generic sentence.
            const errMsg =
                typeof data.message === 'string'
                    ? data.message
                    : typeof data.error === 'string'
                      ? data.error
                      : `Request failed (${response.status})`;

            throw new Error(errMsg);
        }

        const data = (await response.json()) as {
            text: string;
            conversation_id: string | null;
            workflow: WorkflowProposal | null;
            answered_by?: AnsweredBy | null;
            invocation_id?: string | null;
            cards?: ChatCard[];
            tool_groups?: TurnToolGroups;
        };

        if (turnThread !== thread) {
            void refreshRecent(true);

            return;
        }

        if (
            data.conversation_id &&
            data.conversation_id !== activeConversationId.value
        ) {
            setActiveConversation(data.conversation_id);
        }

        messages.value.push({
            role: 'assistant',
            text: data.text,
            ts: Date.now(),
            uid: messageUid(),
            workflow: data.workflow,
            workflowResolved: null,
            answered_by: data.answered_by ?? null,
            invocation_id: data.invocation_id ?? null,
            cards: data.cards ?? [],
            tool_groups: data.tool_groups ?? null,
        });

        if (data.conversation_id) {
            rememberConversation(data.conversation_id);
        }
    }

    /**
     * Stream a normal chat turn: push an empty assistant bubble, grow it from the
     * SSE text deltas, mark tool starts as pending steps, then (once the stream
     * ends) resolve the conversation id and poll for any proposed workflow.
     */
    async function sendStreamingTurn(
        bodyMessage: string,
        files: File[],
        loadToolGroups?: ToolGroupValue[],
        answeredCard?: string,
    ): Promise<void> {
        // Read the element back out of the reactive array so mutations to `.text`
        // during streaming go through Vue's proxy and re-render the bubble.
        const index =
            messages.value.push({
                role: 'assistant',
                text: '',
                ts: Date.now(),
                uid: messageUid(),
                reasoning: '',
                toolCalls: [],
                cards: [],
                workflow: null,
                workflowResolved: null,
            }) - 1;
        const assistantMessage = messages.value[index];
        const turnThread = thread;
        streamingIndex.value = index;
        streaming.value = true;

        const knownConversationId = activeConversationId.value;
        // The picker is locked for the turn, so this is who answers it.
        const answeredBy = effectiveAnsweredBy.value;

        streamAbortController = new AbortController();

        const result = await streamChat({
            message: bodyMessage,
            conversationId: knownConversationId,
            mode: mode.value,
            attachments: files,
            override: override.value,
            pinnedToolGroups: pinnedToolGroups?.value,
            loadToolGroups,
            answeredCard,
            signal: streamAbortController.signal,
            onText: (accumulated) => {
                assistantMessage.text = accumulated;
            },
            onReasoning: (accumulated) => {
                assistantMessage.reasoning = accumulated;
            },
            onToolCall: (call) => {
                const calls = assistantMessage.toolCalls ?? [];
                const existing = calls.findIndex((c) => c.id === call.id);
                assistantMessage.toolCalls =
                    existing === -1
                        ? [...calls, call]
                        : calls.map((c, i) => (i === existing ? call : c));

                if (turnThread !== thread) {
                    return;
                }

                setPendingStep({
                    conversationId: activeConversationId.value ?? '',
                    toolName: call.name,
                    status: call.status === 'running' ? 'started' : 'finished',
                    occurredAt: new Date().toISOString(),
                });
            },
            onCard: (card) => {
                assistantMessage.cards = [
                    ...(assistantMessage.cards ?? []),
                    card,
                ];
            },
        })
            .catch((e: unknown) => {
                // A failed turn the server stored still belongs to a conversation
                // the user can continue — adopt it so a retry doesn't start over.
                if (e instanceof ChatStreamError && e.conversationId) {
                    adoptConversation(
                        e.conversationId,
                        knownConversationId,
                        turnThread,
                    );
                }

                throw e;
            })
            .finally(() => {
                streamAbortController = null;
                streaming.value = false;
            });

        if (result.stopped) {
            assistantMessage.stopped = true;

            // A stopped brand-new chat has a row only if a step completed, so
            // adopting the minted id could 404 the next turn; refresh the picker
            // instead and let the user open it from there.
            if (knownConversationId && turnThread === thread) {
                rememberConversation(knownConversationId);
            } else {
                void refreshRecent(true);
            }

            return;
        }

        assistantMessage.answered_by = result.answeredBy ?? answeredBy;
        assistantMessage.invocation_id = result.invocationId ?? null;
        assistantMessage.tool_groups = result.toolGroups ?? null;

        // RUN_STARTED/RUN_FINISHED carry the conversation id as `threadId`: for an
        // existing conversation it echoes what we sent, for a brand-new one it is
        // the id minted for the turn. Adopt it directly — no recency guessing.
        const conversationId = result.conversationId;

        if (conversationId) {
            adoptConversation(conversationId, knownConversationId, turnThread);
        }

        if (conversationId && turnThread === thread) {
            const pending = await jsonRequest<{
                workflow: WorkflowProposal | null;
            }>(
                'GET',
                AIChatController.pendingWorkflow.url({
                    query: { conversation_id: conversationId },
                }),
            );
            assistantMessage.workflow = pending.workflow;
        }
    }

    /**
     * Make the turn's conversation the active one. When the user has opened
     * another thread meanwhile, only the picker learns about it.
     */
    function adoptConversation(
        conversationId: string,
        knownConversationId: string | null,
        turnThread: number,
    ): void {
        if (turnThread !== thread) {
            void refreshRecent(true);

            return;
        }

        if (conversationId !== knownConversationId) {
            setActiveConversation(conversationId);
        }

        rememberConversation(conversationId);
    }

    /**
     * Keep the recent-conversation picker in sync after a completed turn and pull
     * the queued auto-generated title once it lands.
     */
    function rememberConversation(conversationId: string): void {
        upsertConversation({
            id: conversationId,
            title:
                messages.value
                    .find((m) => m.role === 'user')
                    ?.text.slice(0, 60) ?? 'New chat',
            updated_at: new Date().toISOString(),
        });
        // Pull the freshly-generated auto-title (queued) when it lands.
        void refreshRecent(true);
    }

    function approveWorkflow(message: ChatMessage): void {
        void resolveWorkflow(
            message,
            'approved',
            'I approve the proposed workflow.',
        );
    }

    function declineWorkflow(message: ChatMessage): void {
        void resolveWorkflow(
            message,
            'declined',
            'I decline the proposed workflow.',
        );
    }

    function stopStreaming(): void {
        streamAbortController?.abort();
    }

    /**
     * Run one turn: flag it in flight, send it, and surface a failure on the
     * empty assistant bubble it left behind.
     */
    async function runTurn(send: () => Promise<void>): Promise<void> {
        const turnThread = thread;
        sending.value = true;
        error.value = null;
        setPendingStep(null);

        await scrollToBottom();

        try {
            await send();
        } catch (e) {
            if (turnThread !== thread) {
                return;
            }

            error.value = e instanceof Error ? e.message : 'Unknown error';

            const last = messages.value[messages.value.length - 1];

            if (last?.role === 'assistant' && !last.text) {
                last.failed = true;
            }
        } finally {
            sending.value = false;

            if (turnThread === thread) {
                streamingIndex.value = null;
                setPendingStep(null);
                await scrollToBottom();
            }
        }
    }

    async function sendUserMessage(
        submission: ComposerSubmission,
    ): Promise<void> {
        if (sending.value) {
            return;
        }

        // The object URLs stay alive so the sent bubble keeps its previews.
        messages.value.push({
            role: 'user',
            text: submission.text,
            ts: Date.now(),
            uid: messageUid(),
            answered_card: submission.answeredCard ?? null,
            attachments: submission.pendingFiles.map((p) => ({
                id: 0,
                name: p.file.name,
                mime: p.file.type,
                url: p.previewUrl ?? '',
            })),
        });

        await runTurn(() =>
            sendStreamingTurn(
                submission.text,
                submission.pendingFiles.map((p) => p.file),
                submission.loadToolGroups,
                submission.answeredCard,
            ),
        );
    }

    async function resolveWorkflow(
        message: ChatMessage,
        action: 'approved' | 'declined',
        syntheticUserText: string,
    ): Promise<void> {
        if (!message.workflow || message.workflowResolved) {
            return;
        }

        // Optimistically hide the buttons so a double-click can't submit twice,
        // but restore them if the continuation request fails — the backend
        // workflow is still `proposed`, and without the buttons the proposal
        // would be permanently stranded showing a false "Approved."/"Declined."
        message.workflowResolved = action;

        const workflowId = message.workflow.id;

        await runTurn(() =>
            sendBlockingTurn(syntheticUserText, {
                workflow_id: workflowId,
                workflow_action: action,
            }),
        );

        if (error.value !== null) {
            message.workflowResolved = null;
        }
    }

    /**
     * A loaded reply's cards do not remember their pick: read it back from the
     * user message that answered it. That message names the card it answered;
     * one sent before it did is matched to the first card its text answers.
     */
    function inferChoices(): void {
        messages.value.forEach((message, index) => {
            const next = messages.value[index + 1];

            if (message.chosen !== undefined || next?.role !== 'user') {
                return;
            }

            message.chosen = {};

            const answerable = (message.cards ?? []).filter(
                (card) =>
                    card.type === 'choices' || card.type === 'tool_request',
            );
            const named = answerable.filter(
                (card) => card.id === next.answered_card,
            );

            for (const card of next.answered_card ? named : answerable) {
                const labels =
                    card.type === 'tool_request'
                        ? toolRequestPick(card, next.text)
                        : inferChosenLabels([card], next.text);

                if (labels.length > 0) {
                    message.chosen = { [card.id]: labels };

                    return;
                }
            }
        });
    }

    /** Send the picked option labels as the user's answer to that card. */
    function choose(
        message: ChatMessage,
        card: ChoicesCard,
        labels: string[],
    ): void {
        if (sending.value || labels.length === 0) {
            return;
        }

        message.chosen = { ...message.chosen, [card.id]: labels };
        void sendUserMessage({
            text: labels.join(', '),
            pendingFiles: [],
            answeredCard: card.id,
        });
    }

    /**
     * Answer the assistant's tool request. Load also asks the server to carry
     * the groups for this one turn; the server only honours it when the latest
     * reply requested exactly those groups.
     */
    function answerToolRequest(
        message: ChatMessage,
        card: ToolRequestCard,
        load: boolean,
    ): void {
        if (sending.value) {
            return;
        }

        message.chosen = {
            ...message.chosen,
            [card.id]: [load ? 'load' : 'decline'],
        };
        void sendUserMessage({
            text: toolRequestAnswer(card, load),
            pendingFiles: [],
            answeredCard: card.id,
            ...(load
                ? { loadToolGroups: card.groups.map((group) => group.group) }
                : {}),
        });
    }

    /** Action request ids whose approve/reject request is in flight. */
    const reviewingActionIds = ref<number[]>([]);

    /**
     * Approve or reject a queued action through the Action Queue's bulk review.
     * A review that did not start (reviewed elsewhere first) marks the card
     * 'changed'; a refused request leaves it as it was.
     */
    async function reviewAction(
        card: ActionRequestCard,
        action: 'approve' | 'reject',
    ): Promise<void> {
        if (reviewingActionIds.value.includes(card.id)) {
            return;
        }

        reviewingActionIds.value = [...reviewingActionIds.value, card.id];

        const summary = await submitBulk(ActionRequestController.bulk.url(), {
            ids: [card.id],
            action,
        });

        reviewingActionIds.value = reviewingActionIds.value.filter(
            (id) => id !== card.id,
        );

        if (summary === null) {
            return;
        }

        if (summary.started !== 1) {
            card.status = 'changed';

            return;
        }

        // The pending-actions badge follows the ActionRequest broadcast's
        // pending_count; reloading `nav` would re-run whichever page is open.
        card.status = action === 'approve' ? 'approved' : 'rejected';
    }

    /**
     * Approve or reject a subtitle audit batch's pending replacements through
     * the bulk review, in chunks of at most BULK_MAX_ITEMS ids (the bulk
     * endpoint's cap), sent one after another. While they run their ids sit
     * in `reviewingActionIds`. Each chunk's episodes take the new status when
     * every request in it started; otherwise (some were reviewed elsewhere
     * first, or are gone) they read 'changed', as a single card does, and the
     * server's toast gives the counts. A refused chunk stops the run and
     * leaves its episodes and the ones after it pending, as they were.
     *
     * A partial chunk's summary only counts, so the card is re-read from the
     * server right after that chunk, before the next one is sent, which
     * replaces 'changed' with each row's true status while the rest of a long
     * run is still going. When that read fails the optimistic statuses stay,
     * without another toast.
     */
    async function reviewBatch(
        card: SubtitleAuditBatchCard,
        action: 'approve' | 'reject',
    ): Promise<void> {
        const ids = [...card.pending_action_request_ids];

        if (
            ids.length === 0 ||
            ids.some((id) => reviewingActionIds.value.includes(id))
        ) {
            return;
        }

        reviewingActionIds.value = [...reviewingActionIds.value, ...ids];

        try {
            for (
                let offset = 0;
                offset < ids.length;
                offset += BULK_MAX_ITEMS
            ) {
                const chunk = ids.slice(offset, offset + BULK_MAX_ITEMS);
                const summary = await submitBulk(
                    ActionRequestController.bulk.url(),
                    { ids: chunk, action },
                );

                if (summary === null) {
                    return;
                }

                const status =
                    summary.started === chunk.length
                        ? action === 'approve'
                            ? 'approved'
                            : 'rejected'
                        : 'changed';

                card.episodes.forEach((episode) => {
                    if (
                        episode.action_request_id !== null &&
                        chunk.includes(episode.action_request_id)
                    ) {
                        episode.action_status = status;
                    }
                });
                card.pending_action_request_ids =
                    card.pending_action_request_ids.filter(
                        (id) => !chunk.includes(id),
                    );

                if (isPartialBulkRun(summary, chunk.length)) {
                    await refreshBatchCard(card);
                }
            }
        } finally {
            reviewingActionIds.value = reviewingActionIds.value.filter(
                (id) => !ids.includes(id),
            );
        }
    }

    /**
     * Replace a batch card's statuses with the server's. A failed read keeps
     * the card as it is: the bulk review already toasted its counts.
     */
    async function refreshBatchCard(
        card: SubtitleAuditBatchCard,
    ): Promise<void> {
        try {
            const fresh = await jsonRequest<SubtitleAuditBatchCard>(
                'GET',
                SubtitleAuditBatchController.url(card.id),
            );

            card.episodes = fresh.episodes;
            card.status = fresh.status;
            card.pending_action_request_ids = fresh.pending_action_request_ids;
        } catch {
            // The optimistic statuses stay.
        }
    }

    /** The newest message, when it is an assistant reply. */
    const latestAssistant = computed<ChatMessage | null>(() => {
        const last = messages.value[messages.value.length - 1];

        return last?.role === 'assistant' ? last : null;
    });

    return {
        messages,
        sending,
        error,
        streamingIndex,
        canStop,
        latestAssistant,
        reviewingActionIds,
        resetThread,
        messageUid,
        inferChoices,
        sendUserMessage,
        stopStreaming,
        approveWorkflow,
        declineWorkflow,
        choose,
        answerToolRequest,
        reviewAction,
        reviewBatch,
    };
}
