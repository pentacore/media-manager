import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import { nextTick } from 'vue';
import {
    RECONNECT_RELOAD_TIMEOUT_MS,
    useRealtimeList,
} from '@/composables/useRealtimeList';
import type { UseRealtimeListOptions } from '@/composables/useRealtimeList';
import { fakeWebSocket } from '@/test/fakeWebSocket';
import { withSetup } from '@/test/withSetup';
import type { BroadcastEvents } from '@/typefinder';

vi.mock('@/composables/useWebSocket', async () =>
    (await import('@/test/fakeWebSocket')).fakeWebSocketModule(),
);

type Row = BroadcastEvents['ServiceHealthChanged'];

const CH = 'rows';
const EVENT = 'ServiceHealthChanged';
const EV = `.${EVENT}`;

/** A row; `message` is the field the tests vary. */
function row(id: number, message: string): Row {
    return {
        id,
        name: 'svc',
        type: 'radarr',
        is_active: true,
        status: 'healthy',
        message,
        last_seen_at: null,
    } as Row;
}

function mountList(
    options: Partial<UseRealtimeListOptions<Row, typeof EVENT>> = {},
) {
    const mounted = withSetup(() =>
        useRealtimeList<Row, typeof EVENT>({
            channel: CH,
            event: EVENT,
            keyField: 'id',
            ...options,
        } as UseRealtimeListOptions<Row, typeof EVENT>),
    );

    mounted.result.subscribe();

    return mounted;
}

function push(payload: Row, channel = CH): void {
    fakeWebSocket.emit(channel, EV, payload);
}

describe('useRealtimeList', () => {
    beforeEach(() => {
        fakeWebSocket.reset();
    });

    describe('upserting', () => {
        it('prepends a new key by default and replaces an existing one in place', () => {
            const { result } = mountList({
                initial: [row(1, 'a')],
            });

            push(row(2, 'b'));
            push(row(1, 'a2'));

            expect(result.items.value).toEqual([row(2, 'b'), row(1, 'a2')]);
        });

        it('appends a new key with prepend: false', () => {
            const { result } = mountList({
                initial: [row(1, 'a')],
                prepend: false,
            });

            push(row(2, 'b'));

            expect(result.items.value.map((r) => r.id)).toEqual([1, 2]);
        });

        it('respects cap, dropping the oldest end', () => {
            const prepended = mountList({ cap: 2 });

            push(row(1, ''));
            push(row(2, ''));
            push(row(3, ''));

            expect(prepended.result.items.value.map((r) => r.id)).toEqual([
                3, 2,
            ]);

            prepended.unmount();

            const appended = mountList({ cap: 2, prepend: false });

            push(row(1, ''));
            push(row(2, ''));
            push(row(3, ''));

            expect(appended.result.items.value.map((r) => r.id)).toEqual([
                2, 3,
            ]);
        });

        it('dedupes a row arriving on two channels', () => {
            const { result } = mountList({ channel: ['a', 'b'] });

            push(row(1, 'x'), 'a');
            push(row(1, 'x'), 'b');

            expect(result.items.value).toHaveLength(1);
        });

        it('applies map to the payload', () => {
            const { result } = withSetup(() =>
                useRealtimeList<Row, 'ServiceConnectionDeleted'>({
                    channel: CH,
                    event: 'ServiceConnectionDeleted',
                    keyField: 'id',
                    map: (payload) => row(payload.id, 'deleted'),
                }),
            );

            result.subscribe();
            fakeWebSocket.emit(CH, '.ServiceConnectionDeleted', { id: 1 });

            expect(result.items.value).toEqual([row(1, 'deleted')]);
        });

        it('lets replaces veto an older row but always adds an unlisted one', () => {
            const { result } = mountList({
                initial: [row(1, '5')],
                replaces: (current, incoming) =>
                    Number(incoming.message) > Number(current.message),
            });

            push(row(1, '3'));

            expect(result.items.value).toEqual([row(1, '5')]);

            push(row(1, '7'));

            expect(result.items.value).toEqual([row(1, '7')]);

            push(row(2, '0'));

            expect(result.items.value.map((r) => r.id)).toEqual([2, 1]);
        });
    });

    describe('pausing', () => {
        it('counts stale instead of applying, and resume() zeroes it', () => {
            const { result } = mountList();

            result.pause();
            push(row(1, ''));
            push(row(2, ''));

            expect(result.items.value).toEqual([]);
            expect(result.staleCount.value).toBe(2);

            result.resume();

            expect(result.staleCount.value).toBe(0);
            expect(result.isPaused.value).toBe(false);
        });

        it('honours countsAsStale', () => {
            const { result } = mountList({
                countsAsStale: (payload) => payload.id !== 1,
            });

            result.pause();
            push(row(1, ''));
            push(row(2, ''));

            expect(result.staleCount.value).toBe(1);
        });
    });

    describe('reconnect', () => {
        it('calls refresh once', () => {
            const refresh = vi.fn();

            mountList({ refresh });
            fakeWebSocket.reconnect();

            expect(refresh).toHaveBeenCalledTimes(1);
        });

        it('does not listen for reconnects without a refresh', () => {
            const { result } = mountList();

            result.pause();
            fakeWebSocket.reconnect();

            expect(result.staleCount.value).toBe(0);
            expect(result.missedReconnect.value).toBe(false);
        });

        it('while paused sets missedReconnect, and resume() refreshes once and clears it', () => {
            const refresh = vi.fn();
            const { result } = mountList({ refresh });

            result.pause();
            fakeWebSocket.reconnect();

            expect(refresh).not.toHaveBeenCalled();
            expect(result.missedReconnect.value).toBe(true);
            expect(result.staleCount.value).toBe(0);

            result.resume();

            expect(refresh).toHaveBeenCalledTimes(1);
            expect(result.missedReconnect.value).toBe(false);
        });

        it('re-applies rows pushed during a reload on reseed, until done() ends the window', async () => {
            let done!: () => void;
            const { result } = mountList({
                refresh: (finish) => {
                    done = finish;
                },
            });

            fakeWebSocket.reconnect();
            push(row(9, 'live'));
            result.reseed([row(1, 'older')]);

            expect(result.items.value).toEqual([
                row(9, 'live'),
                row(1, 'older'),
            ]);

            done();
            await nextTick();
            result.reseed([row(1, 'older')]);

            expect(result.items.value).toEqual([row(1, 'older')]);
        });

        it('closes the reload window after RECONNECT_RELOAD_TIMEOUT_MS when refresh never calls done', async () => {
            vi.useFakeTimers();

            try {
                const { result } = mountList({ refresh: () => {} });

                fakeWebSocket.reconnect();
                push(row(9, 'live'));
                result.reseed([row(1, 'older')]);

                expect(result.items.value.map((r) => r.id)).toEqual([9, 1]);

                vi.advanceTimersByTime(RECONNECT_RELOAD_TIMEOUT_MS);
                await nextTick();
                result.reseed([row(1, 'older')]);

                expect(result.items.value).toEqual([row(1, 'older')]);
            } finally {
                vi.useRealTimers();
            }
        });

        it('re-applies buffered rows through replaces on reseed', () => {
            const { result } = mountList({
                refresh: () => {},
                replaces: (current, incoming) =>
                    Number(incoming.message) > Number(current.message),
            });

            fakeWebSocket.reconnect();
            push(row(1, '3'));
            result.reseed([row(1, '5'), row(2, 'x')]);

            expect(result.items.value).toEqual([row(1, '5'), row(2, 'x')]);
        });

        it('reseed() clears missedReconnect', () => {
            const { result } = mountList({ refresh: vi.fn() });

            result.pause();
            fakeWebSocket.reconnect();

            expect(result.missedReconnect.value).toBe(true);

            result.reseed([]);

            expect(result.missedReconnect.value).toBe(false);
        });

        it('ignores a done from before unsubscribe()', async () => {
            const dones: Array<() => void> = [];
            const { result } = mountList({
                refresh: (finish) => {
                    dones.push(finish);
                },
            });

            fakeWebSocket.reconnect();
            result.unsubscribe();
            result.subscribe();
            fakeWebSocket.reconnect();
            push(row(9, 'live'));

            dones[0]();
            await nextTick();
            result.reseed([]);

            expect(result.items.value).toEqual([row(9, 'live')]);
        });

        it('keeps the buffer until the last of two overlapping reloads is done', async () => {
            const dones: Array<() => void> = [];
            const { result } = mountList({
                refresh: (finish) => {
                    dones.push(finish);
                },
            });

            fakeWebSocket.reconnect();
            fakeWebSocket.reconnect();
            push(row(9, 'live'));

            dones[0]();
            await nextTick();
            result.reseed([]);

            expect(result.items.value).toEqual([row(9, 'live')]);

            dones[1]();
            await nextTick();
            result.reseed([]);

            expect(result.items.value).toEqual([]);
        });
    });

    describe('lifecycle', () => {
        it('releases every lease and stops reconnect handling on unmount', () => {
            const refresh = vi.fn();
            const { unmount } = mountList({ channel: ['a', 'b'], refresh });

            expect(fakeWebSocket.listenerCount('a')).toBe(1);
            expect(fakeWebSocket.listenerCount('b')).toBe(1);

            unmount();

            expect(fakeWebSocket.listenerCount('a')).toBe(0);
            expect(fakeWebSocket.listenerCount('b')).toBe(0);

            fakeWebSocket.reconnect();

            expect(refresh).not.toHaveBeenCalled();
        });

        it('joins once when subscribe is called twice', () => {
            const { result } = mountList();

            result.subscribe();

            expect(fakeWebSocket.listenerCount(CH)).toBe(1);
        });
    });
});
