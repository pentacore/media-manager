import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import { computed, ref } from 'vue';
import { toolRequestAnswer } from '@/components/ai/chatCards';
import type {
    ChatMessage,
    ChoicesCard,
    ToolRequestCard,
} from '@/components/ai/types';
import { useAiChat } from '@/composables/useAiChat';
import { useChatTurns } from '@/composables/useChatTurns';
import { frame, sseResponse } from '@/test/sseResponse';
import { withSetup } from '@/test/withSetup';

function mountTurns() {
    return withSetup(() =>
        useChatTurns({
            mode: ref('advisory'),
            override: ref({ provider: null, model: null, reasoning: null }),
            answeredBy: computed(() => null),
            scrollToBottom: async () => {},
        }),
    ).result;
}

function choices(id: string, labels: string[]): ChoicesCard {
    return {
        type: 'choices',
        id,
        question: 'Pick one',
        multiple: false,
        options: labels.map((label) => ({ label, description: null })),
    };
}

const toolRequest: ToolRequestCard = {
    type: 'tool_request',
    id: 'tr-1',
    groups: [{ group: 'downloads', label: 'Media' }],
    reason: 'Needs media tools',
};

let uid = 0;

function assistant(
    cards: ChatMessage['cards'],
    extra: Partial<ChatMessage> = {},
): ChatMessage {
    return {
        role: 'assistant',
        text: 'Reply',
        ts: 1,
        uid: uid++,
        cards,
        ...extra,
    };
}

function user(text: string, extra: Partial<ChatMessage> = {}): ChatMessage {
    return { role: 'user', text, ts: 2, uid: uid++, ...extra };
}

describe('inferChoices', () => {
    it('marks the card the next user message names (answered_card)', () => {
        const turns = mountTurns();
        const first = choices('c1', ['Yes', 'No']);
        const second = choices('c2', ['Yes', 'No']);

        turns.messages.value = [
            assistant([first, second]),
            user('No', { answered_card: second.id }),
        ];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toEqual({ [second.id]: ['No'] });
    });

    it('matches a message without answered_card to the first card its text answers', () => {
        const turns = mountTurns();
        const first = choices('c1', ['Red', 'Green']);
        const second = choices('c2', ['Blue', 'Yellow']);

        turns.messages.value = [assistant([first, second]), user('Yellow')];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toEqual({
            [second.id]: ['Yellow'],
        });
    });

    it('gives the pick to the first card when several match the answer', () => {
        const turns = mountTurns();
        const first = choices('c1', ['Yes', 'No']);
        const second = choices('c2', ['Yes', 'Maybe']);

        turns.messages.value = [assistant([first, second]), user('Yes')];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toEqual({ [first.id]: ['Yes'] });
    });

    it('leaves chosen empty when answered_card names a card not on the message', () => {
        const turns = mountTurns();

        turns.messages.value = [
            assistant([choices('c1', ['Yes', 'No'])]),
            user('Yes', { answered_card: 'missing' }),
        ];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toEqual({});
    });

    it('reads a tool_request answer as load or decline', () => {
        const turns = mountTurns();

        turns.messages.value = [
            assistant([toolRequest]),
            user(toolRequestAnswer(toolRequest, true)),
            assistant([toolRequest]),
            user(toolRequestAnswer(toolRequest, false)),
        ];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toEqual({
            [toolRequest.id]: ['load'],
        });
        expect(turns.messages.value[2].chosen).toEqual({
            [toolRequest.id]: ['decline'],
        });
    });

    it('leaves chosen empty ({}) when the answer matches no option', () => {
        const turns = mountTurns();

        turns.messages.value = [
            assistant([choices('c1', ['Yes', 'No'])]),
            user('Maybe'),
        ];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toEqual({});
    });

    it('does not touch a message that already has chosen', () => {
        const turns = mountTurns();
        const card = choices('c1', ['Yes', 'No']);

        turns.messages.value = [
            assistant([card], { chosen: { [card.id]: ['Yes'] } }),
            user('No'),
        ];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toEqual({ [card.id]: ['Yes'] });
    });

    it("does not touch a message whose next message is not the user's", () => {
        const turns = mountTurns();
        const card = choices('c1', ['Yes', 'No']);

        turns.messages.value = [
            assistant([card]),
            assistant([]),
            assistant([card]),
        ];
        turns.inferChoices();

        expect(turns.messages.value[0].chosen).toBeUndefined();
        expect(turns.messages.value[2].chosen).toBeUndefined();
    });
});

describe('a turn the user has moved on from', () => {
    /** Holds the chat stream open until `answer()`; every other read is empty. */
    function heldStream() {
        let answer: (response: Response) => void = () => {};
        const held = new Promise<Response>((resolve) => {
            answer = resolve;
        });

        vi.stubGlobal(
            'fetch',
            vi.fn((_url: string, init?: RequestInit) =>
                init?.method === 'POST'
                    ? held
                    : Promise.resolve(
                          Response.json({ workflow: null, conversations: [] }),
                      ),
            ),
        );

        return () =>
            answer(
                sseResponse([
                    frame({ type: 'RUN_STARTED', threadId: 'c-old' }),
                    frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'Late' }),
                    frame({ type: 'RUN_FINISHED', threadId: 'c-old' }),
                ]),
            );
    }

    beforeEach(() => {
        document.head.innerHTML = '<meta name="csrf-token" content="tok">';
        useAiChat().setActiveConversation(null);
    });

    it('does not take the panel back to its own conversation', async () => {
        const answer = heldStream();
        const chat = useAiChat();
        const turns = mountTurns();

        const sent = turns.sendUserMessage({ text: 'Hi', pendingFiles: [] });
        await vi.waitFor(() => expect(turns.canStop.value).toBe(true));

        chat.setActiveConversation('c-new');
        turns.resetThread();
        turns.messages.value = [user('Opened')];

        // Still running, so Stop stays and a second send stays blocked.
        expect(turns.canStop.value).toBe(true);
        expect(turns.streamingIndex.value).toBeNull();

        answer();
        await sent;

        expect(chat.activeConversationId.value).toBe('c-new');
        expect(turns.messages.value.map((m) => m.text)).toEqual(['Opened']);
        expect(turns.sending.value).toBe(false);
    });

    it('adopts its conversation when the user stayed', async () => {
        const answer = heldStream();
        const turns = mountTurns();

        const sent = turns.sendUserMessage({ text: 'Hi', pendingFiles: [] });
        answer();
        await sent;

        expect(useAiChat().activeConversationId.value).toBe('c-old');
        expect(turns.messages.value.map((m) => m.text)).toEqual(['Hi', 'Late']);
    });
});
