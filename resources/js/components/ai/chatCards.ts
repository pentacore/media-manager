import type {
    ChatCard,
    ChoiceOption,
    ChoicesCard,
    SubtitleAuditBatchCard,
    ToolGroupValue,
    ToolRequestCard,
} from './types';

/** The SDK's name for `App\Ai\Tools\System\OfferChoicesTool`. */
export const CHOICES_TOOL_NAME = 'OfferChoicesTool';

/** The SDK's name for `App\Ai\Tools\System\RequestToolsTool`. */
export const TOOL_REQUEST_NAME = 'RequestToolsTool';

function isRecord(value: unknown): value is Record<string, unknown> {
    return typeof value === 'object' && value !== null;
}

/** A scalar as text, like PHP's `(string)` cast; anything else is ''. */
function text(value: unknown): string {
    return typeof value === 'string' || typeof value === 'number'
        ? String(value)
        : '';
}

function choicesCard(
    id: string,
    choices: Record<string, unknown>,
): ChoicesCard {
    const options = Array.isArray(choices.options) ? choices.options : [];

    return {
        type: 'choices',
        id,
        question: text(choices.question),
        multiple: Boolean(choices.multiple ?? false),
        options: options.filter(isRecord).map((option): ChoiceOption => ({
            label: text(option.label),
            description:
                typeof option.description === 'string'
                    ? option.description
                    : null,
        })),
    };
}

function toolRequestCard(
    id: string,
    request: Record<string, unknown>,
): ToolRequestCard | null {
    const groups = (Array.isArray(request.groups) ? request.groups : [])
        .filter(isRecord)
        .filter((group) => typeof group.group === 'string')
        .map((group) => ({
            group: group.group as ToolGroupValue,
            label:
                typeof group.label === 'string'
                    ? group.label
                    : (group.group as string),
        }));

    if (groups.length === 0) {
        return null;
    }

    return {
        type: 'tool_request',
        id,
        groups,
        reason: text(request.reason),
    };
}

/** The presenter's batch payload, recognised by its type and integer id. */
function isSubtitleAuditBatchCard(
    value: unknown,
): value is SubtitleAuditBatchCard {
    return (
        isRecord(value) &&
        value.type === 'subtitle_audit_batch' &&
        Number.isInteger(value.id) &&
        Array.isArray(value.episodes) &&
        Array.isArray(value.pending_action_request_ids)
    );
}

/**
 * The card one tool result shows under the reply, or null. Mirrors
 * `ChatCardExtractor::fromToolResults()` for a single result: an
 * OfferChoicesTool result with a `choices` object becomes a choices card
 * (keyed by its tool call id), a repair result's `subtitle_audit_batch`
 * becomes a batch card, a queued action becomes an approval card.
 */
export function cardFromToolResult(
    content: unknown,
    toolCallId: string,
    toolName: string,
): ChatCard | null {
    let result = content;

    if (typeof result === 'string') {
        try {
            result = JSON.parse(result) as unknown;
        } catch {
            return null;
        }
    }

    if (!isRecord(result)) {
        return null;
    }

    if (toolName === CHOICES_TOOL_NAME && isRecord(result.choices)) {
        return choicesCard(toolCallId, result.choices);
    }

    if (toolName === TOOL_REQUEST_NAME && isRecord(result.tool_request)) {
        return toolRequestCard(toolCallId, result.tool_request);
    }

    if (isSubtitleAuditBatchCard(result.subtitle_audit_batch)) {
        return result.subtitle_audit_batch;
    }

    if (result.queued === true && Number.isInteger(result.action_request_id)) {
        return {
            type: 'action_request',
            id: result.action_request_id as number,
            title: typeof result.title === 'string' ? result.title : null,
            status: text(result.status),
            requires_approval: Boolean(result.requires_approval ?? false),
        };
    }

    return null;
}

/**
 * The labels a reloaded reply's choices were answered with: the next user
 * message when it is one offered label, else that message split on ", "
 * (how a multi pick is sent), kept only where it names an offered option.
 */
export function inferChosenLabels(cards: ChatCard[], answer: string): string[] {
    const labels = new Set(
        cards.flatMap((card) =>
            card.type === 'choices'
                ? card.options.map((option) => option.label)
                : [],
        ),
    );

    const whole = answer.trim();

    // A label may itself hold ", " ("Dune, Part Two").
    if (labels.has(whole)) {
        return [whole];
    }

    return whole
        .split(', ')
        .map((part) => part.trim())
        .filter((part) => labels.has(part));
}

/** The text a Load answer sends (also how a reloaded card's answer is read). */
export function toolRequestAnswer(
    card: ToolRequestCard,
    load: boolean,
): string {
    const labels = card.groups.map((group) => group.label).join(' & ');

    return load
        ? `Loaded ${labels} — continue.`
        : `Don't load ${labels} — continue without it.`;
}

/** A reloaded tool request's answer ('load' / 'decline') from the reply text, or none. */
export function toolRequestPick(
    card: ToolRequestCard,
    answer: string,
): string[] {
    if (answer === toolRequestAnswer(card, true)) {
        return ['load'];
    }

    return answer === toolRequestAnswer(card, false) ? ['decline'] : [];
}
