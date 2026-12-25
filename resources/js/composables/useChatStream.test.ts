import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import type { ChatCard } from '@/components/ai/types';
import { ChatStreamError, useChatStream } from '@/composables/useChatStream';
import type { ChatToolCall } from '@/composables/useChatStream';
import { frame, sseResponse } from '@/test/sseResponse';

const abortError = () =>
    new DOMException('The operation was aborted.', 'AbortError');

function stubFetch(response: Response | Error | DOMException) {
    const fetchMock = vi.fn(() =>
        response instanceof Response
            ? Promise.resolve(response)
            : Promise.reject(response),
    );

    vi.stubGlobal('fetch', fetchMock);

    return fetchMock;
}

function baseOptions() {
    return {
        message: 'hi',
        conversationId: null,
        mode: 'advisory' as const,
        onText: vi.fn(),
    };
}

function requestInit(fetchMock: ReturnType<typeof stubFetch>): RequestInit {
    return (fetchMock.mock.calls[0] as unknown as [string, RequestInit])[1];
}

beforeEach(() => {
    document.head.innerHTML = '<meta name="csrf-token" content="tok-123">';
});

describe('useChatStream', () => {
    const { streamChat } = useChatStream();

    it('accumulates text deltas and reports each to onText', async () => {
        stubFetch(
            sseResponse([
                frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'Hel' }),
                frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'lo' }),
                frame({ type: 'REASONING_MESSAGE_CONTENT', delta: 'think' }),
            ]),
        );
        const options = baseOptions();
        const onReasoning = vi.fn();

        const result = await streamChat({ ...options, onReasoning });

        expect(options.onText.mock.calls).toEqual([['Hel'], ['Hello']]);
        expect(onReasoning).toHaveBeenCalledWith('think');
        expect(result).toMatchObject({
            text: 'Hello',
            reasoning: 'think',
            stopped: false,
        });
    });

    it('adopts threadId from RUN_STARTED and RUN_FINISHED', async () => {
        stubFetch(
            sseResponse([frame({ type: 'RUN_STARTED', threadId: 'c-1' })]),
        );

        expect((await streamChat(baseOptions())).conversationId).toBe('c-1');

        stubFetch(
            sseResponse([
                frame({ type: 'RUN_STARTED', threadId: 'c-1' }),
                frame({ type: 'RUN_FINISHED', threadId: 'c-2' }),
            ]),
        );

        expect((await streamChat(baseOptions())).conversationId).toBe('c-2');
    });

    it('keeps the given conversation id when the stream names none', async () => {
        stubFetch(sseResponse([frame({ type: 'RUN_FINISHED' })]));

        const result = await streamChat({
            ...baseOptions(),
            conversationId: 'c-9',
        });

        expect(result.conversationId).toBe('c-9');
    });

    it('reads answeredBy, invocationId and toolGroups from RUN_FINISHED', async () => {
        const answeredBy = {
            provider: 'openrouter',
            model: 'm',
            reasoning_label: null,
        };
        const groups = [
            { group: 'downloads', label: 'Media', source: 'pinned' },
        ];

        stubFetch(
            sseResponse([
                frame({
                    type: 'RUN_FINISHED',
                    answeredBy,
                    invocationId: 'inv-1',
                    toolGroups: groups,
                }),
            ]),
        );

        expect(await streamChat(baseOptions())).toMatchObject({
            answeredBy,
            invocationId: 'inv-1',
            toolGroups: groups,
        });

        stubFetch(
            sseResponse([frame({ type: 'RUN_FINISHED', toolGroups: 'all' })]),
        );

        expect((await streamChat(baseOptions())).toolGroups).toBe('all');
    });

    it('ignores those fields on RUN_STARTED', async () => {
        stubFetch(
            sseResponse([
                frame({
                    type: 'RUN_STARTED',
                    invocationId: 'inv-1',
                    toolGroups: 'all',
                    answeredBy: { provider: null },
                }),
            ]),
        );

        const result = await streamChat(baseOptions());

        expect(result.invocationId).toBeUndefined();
        expect(result.toolGroups).toBeUndefined();
        expect(result.answeredBy).toBeUndefined();
    });

    it('handles an event split across chunks', async () => {
        const whole = frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'split' });
        const cut = Math.floor(whole.length / 2);

        stubFetch(sseResponse([whole.slice(0, cut), whole.slice(cut)]));
        const options = baseOptions();

        const result = await streamChat(options);

        expect(result.text).toBe('split');
        expect(options.onText).toHaveBeenCalledTimes(1);
    });

    it('handles a multi-byte character split across chunks', async () => {
        const bytes = new TextEncoder().encode(
            frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'é' }),
        );
        const cut = bytes.indexOf(0xc3) + 1;
        const body = new ReadableStream<Uint8Array>({
            start(controller) {
                controller.enqueue(bytes.slice(0, cut));
                controller.enqueue(bytes.slice(cut));
                controller.close();
            },
        });

        stubFetch(new Response(body));

        expect((await streamChat(baseOptions())).text).toBe('é');
    });

    it('handles a final frame without the trailing blank line', async () => {
        stubFetch(
            sseResponse([
                frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'x' }),
                `data: ${JSON.stringify({ type: 'RUN_FINISHED', threadId: 'c-3' })}`,
            ]),
        );

        const result = await streamChat(baseOptions());

        expect(result.text).toBe('x');
        expect(result.conversationId).toBe('c-3');
    });

    it('skips lines that are not data or not JSON', async () => {
        stubFetch(
            sseResponse([
                ': keep-alive\n\n',
                'data: not json\n\n',
                frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'ok' }),
            ]),
        );

        expect((await streamChat(baseOptions())).text).toBe('ok');
    });

    it('throws ChatStreamError with the stored conversation id on RUN_ERROR', async () => {
        stubFetch(
            sseResponse([
                frame({
                    type: 'RUN_ERROR',
                    message: 'Budget hit',
                    threadId: 'c-7',
                }),
            ]),
        );

        const error = await streamChat(baseOptions()).catch((e: unknown) => e);

        expect(error).toBeInstanceOf(ChatStreamError);
        expect(error).toMatchObject({
            message: 'Budget hit',
            conversationId: 'c-7',
            name: 'ChatStreamError',
        });

        stubFetch(sseResponse([frame({ type: 'RUN_ERROR' })]));

        const bare = await streamChat(baseOptions()).catch((e: unknown) => e);

        expect(bare).toBeInstanceOf(ChatStreamError);
        expect(bare).toMatchObject({
            message: 'The AI stream reported an error.',
            conversationId: null,
        });
    });

    it('marks a tool call failed when its result is {"error": ...} or metadata.error, and done otherwise', async () => {
        const start = (id: string) =>
            frame({
                type: 'TOOL_CALL_START',
                toolCallId: id,
                toolCallName: 'T',
            });

        stubFetch(
            sseResponse([
                start('a'),
                frame({
                    type: 'TOOL_CALL_RESULT',
                    toolCallId: 'a',
                    content: JSON.stringify({ error: 'nope' }),
                }),
                start('b'),
                frame({
                    type: 'TOOL_CALL_RESULT',
                    toolCallId: 'b',
                    content: 'plain',
                    metadata: { error: 'sdk failure' },
                }),
                start('c'),
                frame({
                    type: 'TOOL_CALL_RESULT',
                    toolCallId: 'c',
                    content: JSON.stringify({ ok: true }),
                }),
                start('d'),
                frame({
                    type: 'TOOL_CALL_RESULT',
                    toolCallId: 'd',
                    content: JSON.stringify({ error: 42 }),
                }),
                frame({
                    type: 'TOOL_CALL_RESULT',
                    toolCallId: 'unknown',
                    content: '{}',
                }),
            ]),
        );
        const seen: ChatToolCall[] = [];

        await streamChat({ ...baseOptions(), onToolCall: (c) => seen.push(c) });

        const statuses = (id: string) =>
            seen.filter((c) => c.id === id).map((c) => c.status);

        expect(statuses('a')).toEqual(['running', 'failed']);
        expect(statuses('b')).toEqual(['running', 'failed']);
        expect(statuses('c')).toEqual(['running', 'done']);
        expect(statuses('d')).toEqual(['running', 'done']);
        expect(seen.find((c) => c.id === 'unknown')).toBeUndefined();
        expect(seen[0]).toEqual({
            id: 'a',
            name: 'T',
            status: 'running',
            activity: [],
        });
    });

    it("shows the tail of a sub-agent's output from ACTIVITY_SNAPSHOT", async () => {
        const output = `${'a'.repeat(100)}\n\n${'b'.repeat(100)}`;

        stubFetch(
            sseResponse([
                frame({
                    type: 'TOOL_CALL_START',
                    toolCallId: 't1',
                    toolCallName: 'Agent',
                }),
                frame({
                    type: 'ACTIVITY_SNAPSHOT',
                    messageId: 't1',
                    content: { output },
                }),
                frame({
                    type: 'ACTIVITY_SNAPSHOT',
                    messageId: 't1',
                    content: { output: ' short\n one ' },
                }),
                frame({
                    type: 'ACTIVITY_SNAPSHOT',
                    messageId: 't1',
                    content: { output: '   ' },
                }),
                frame({
                    type: 'ACTIVITY_SNAPSHOT',
                    messageId: 'other',
                    content: { output: 'x' },
                }),
            ]),
        );
        const seen: ChatToolCall[] = [];

        await streamChat({ ...baseOptions(), onToolCall: (c) => seen.push(c) });

        expect(seen).toHaveLength(3);

        const tail = seen[1].activity[0];

        expect(tail.startsWith('…')).toBe(true);
        expect(tail).toHaveLength(161);
        expect(tail.endsWith('b'.repeat(100))).toBe(true);
        expect(tail).not.toContain('\n');
        expect(seen[2].activity).toEqual(['short one']);
    });

    it('calls onCard when a tool result yields a card', async () => {
        const choices = {
            choices: {
                question: 'Which?',
                multiple: false,
                options: [{ label: 'A', description: null }],
            },
        };

        stubFetch(
            sseResponse([
                frame({
                    type: 'TOOL_CALL_START',
                    toolCallId: 'c1',
                    toolCallName: 'OfferChoicesTool',
                }),
                frame({
                    type: 'TOOL_CALL_RESULT',
                    toolCallId: 'c1',
                    content: JSON.stringify(choices),
                }),
                frame({
                    type: 'TOOL_CALL_START',
                    toolCallId: 'c2',
                    toolCallName: 'Other',
                }),
                frame({
                    type: 'TOOL_CALL_RESULT',
                    toolCallId: 'c2',
                    content: JSON.stringify({ nothing: true }),
                }),
            ]),
        );
        const cards: ChatCard[] = [];

        await streamChat({ ...baseOptions(), onCard: (c) => cards.push(c) });

        expect(cards).toEqual([
            {
                type: 'choices',
                id: 'c1',
                question: 'Which?',
                multiple: false,
                options: [{ label: 'A', description: null }],
            },
        ]);
    });

    describe('a non-ok response', () => {
        const failure = (body: unknown, status = 500) =>
            stubFetch(
                new Response(
                    typeof body === 'string' ? body : JSON.stringify(body),
                    { status },
                ),
            );

        it('prefers the first validation error', async () => {
            failure(
                {
                    errors: { message: ['Too long'], mode: ['Bad mode'] },
                    message: 'The given data was invalid.',
                    error: 'x',
                },
                422,
            );

            await expect(streamChat(baseOptions())).rejects.toThrow('Too long');
        });

        it('then message, then error, then the status', async () => {
            failure({ message: 'Budget reached', error: 'budget' }, 429);
            await expect(streamChat(baseOptions())).rejects.toThrow(
                'Budget reached',
            );

            failure({ error: 'Something broke' });
            await expect(streamChat(baseOptions())).rejects.toThrow(
                'Something broke',
            );

            failure({});
            await expect(streamChat(baseOptions())).rejects.toThrow(
                'Request failed (500)',
            );

            failure('<html>oops</html>', 502);
            await expect(streamChat(baseOptions())).rejects.toThrow(
                'Request failed (502)',
            );
        });
    });

    it('throws on an ok response without a body', async () => {
        stubFetch(new Response(null, { status: 200 }));

        await expect(streamChat(baseOptions())).rejects.toThrow(
            'Request failed (200)',
        );
    });

    it('rethrows a network failure other than an abort', async () => {
        stubFetch(new TypeError('Failed to fetch'));

        await expect(streamChat(baseOptions())).rejects.toThrow(
            'Failed to fetch',
        );
    });

    it('rethrows a mid-stream failure other than an abort', async () => {
        stubFetch(sseResponse([], undefined, new Error('connection reset')));

        await expect(streamChat(baseOptions())).rejects.toThrow(
            'connection reset',
        );
    });

    it('returns stopped when aborted before the response', async () => {
        stubFetch(abortError());

        expect(
            await streamChat({ ...baseOptions(), conversationId: 'c-5' }),
        ).toEqual({
            text: '',
            reasoning: '',
            conversationId: 'c-5',
            stopped: true,
        });
    });

    it('returns partial text and stopped when aborted mid-stream', async () => {
        stubFetch(
            sseResponse(
                [
                    frame({ type: 'RUN_STARTED', threadId: 'c-8' }),
                    frame({ type: 'TEXT_MESSAGE_CONTENT', delta: 'part' }),
                ],
                undefined,
                abortError(),
            ),
        );

        expect(await streamChat(baseOptions())).toEqual({
            text: 'part',
            reasoning: '',
            conversationId: 'c-8',
            stopped: true,
        });
    });

    describe('the request', () => {
        it('sends JSON for a text-only turn', async () => {
            const fetchMock = stubFetch(sseResponse([]));
            const controller = new AbortController();

            await streamChat({
                ...baseOptions(),
                conversationId: 'c-1',
                mode: 'executive',
                override: { provider: 'p', model: 'm', reasoning: null },
                pinnedToolGroups: ['downloads'],
                loadToolGroups: ['requests'],
                answeredCard: 'card-1',
                signal: controller.signal,
            });

            const [url, init] = fetchMock.mock.calls[0] as unknown as [
                string,
                RequestInit,
            ];

            expect(url).toBe('/ai/chat/stream');
            expect(init.method).toBe('POST');
            expect(init.credentials).toBe('same-origin');
            expect(init.signal).toBe(controller.signal);
            expect(init.headers).toEqual({
                'Content-Type': 'application/json',
                Accept: 'text/event-stream',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': 'tok-123',
            });
            // override and pinned_tool_groups only go with a first turn.
            expect(JSON.parse(init.body as string)).toEqual({
                message: 'hi',
                conversation_id: 'c-1',
                mode: 'executive',
                load_tool_groups: ['requests'],
                answered_card: 'card-1',
            });
        });

        it('sends override and pinned_tool_groups when conversationId is null', async () => {
            const fetchMock = stubFetch(sseResponse([]));
            const override = { provider: 'p', model: 'm', reasoning: null };

            await streamChat({
                ...baseOptions(),
                override,
                pinnedToolGroups: ['downloads'],
            });

            expect(JSON.parse(requestInit(fetchMock).body as string)).toEqual({
                message: 'hi',
                conversation_id: null,
                mode: 'advisory',
                override,
                pinned_tool_groups: ['downloads'],
            });
        });

        it('sends multipart with attachments', async () => {
            const fetchMock = stubFetch(sseResponse([]));
            const file = new File(['abc'], 'a.txt', { type: 'text/plain' });

            await streamChat({
                ...baseOptions(),
                override: { provider: 'p', model: null, reasoning: 'high' },
                pinnedToolGroups: ['downloads', 'requests'],
                loadToolGroups: ['playback'],
                answeredCard: 'card-2',
                attachments: [file],
            });

            const init = requestInit(fetchMock);
            const form = init.body as FormData;

            expect(form).toBeInstanceOf(FormData);
            // The browser sets the multipart boundary itself.
            expect(init.headers).not.toHaveProperty('Content-Type');
            expect(form.get('message')).toBe('hi');
            expect(form.get('mode')).toBe('advisory');
            expect(form.has('conversation_id')).toBe(false);
            expect(form.get('override[provider]')).toBe('p');
            expect(form.has('override[model]')).toBe(false);
            expect(form.get('override[reasoning]')).toBe('high');
            expect(form.getAll('pinned_tool_groups[]')).toEqual([
                'downloads',
                'requests',
            ]);
            expect(form.getAll('load_tool_groups[]')).toEqual(['playback']);
            expect(form.get('answered_card')).toBe('card-2');
            expect((form.get('attachments[]') as File).name).toBe('a.txt');
        });

        it('sends the conversation id and drops override and pins in multipart on a later turn', async () => {
            const fetchMock = stubFetch(sseResponse([]));

            await streamChat({
                ...baseOptions(),
                conversationId: 'c-4',
                override: { provider: 'p', model: 'm', reasoning: null },
                pinnedToolGroups: ['downloads'],
                attachments: [new File(['a'], 'a.txt')],
            });

            const form = requestInit(fetchMock).body as FormData;

            expect(form.get('conversation_id')).toBe('c-4');
            expect(form.has('override[provider]')).toBe(false);
            expect(form.has('pinned_tool_groups[]')).toBe(false);
        });
    });
});
