import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import { nextTick } from 'vue';
import { useRealtimeList } from '@/composables/useRealtimeList';
import type { UseRealtimeListOptions } from '@/composables/useRealtimeList';
import { fakeWebSocket } from '@/test/fakeWebSocket';
import { withSetup } from '@/test/withSetup';

vi.mock('@/composables/useWebSocket', async () =>
    (await import('@/test/fakeWebSocket')).fakeWebSocketModule(),
);

type Row = { id: number; v: string };

const CH = 'rows';
const EV = '.row.changed';

function mountList<TPayload = Row>(
    options: Partial<UseRealtimeListOptions<Row, TPayload>> = {},
) {
    const mounted = withSetup(() =>
        useRealtimeList<Row, TPayload>({
            channel: CH,
            event: 'row.changed',
            keyField: 'id',
            ...options,
        }),
    );

    mounted.result.subscribe();

    return mounted;
}

function push(row: Row, channel = CH): void {
    fakeWebSocket.emit(channel, EV, row);
}

describe('useRealtimeList', () => {
    beforeEach(() => {
        fakeWebSocket.reset();
    });

    describe('upserting', () => {
        it('prepends a new key by default and replaces an existing one in place', () => {
            const { result } = mountList({
                initial: [{ id: 1, v: 'a' }],
            });

            push({ id: 2, v: 'b' });
            push({ id: 1, v: 'a2' });

            expect(result.items.value).toEqual([
                { id: 2, v: 'b' },
                { id: 1, v: 'a2' },
            ]);
        });

        it('appends a new key with prepend: false', () => {
            const { result } = mountList({
                initial: [{ id: 1, v: 'a' }],
                prepend: false,
            });

            push({ id: 2, v: 'b' });

            expect(result.items.value.map((r) => r.id)).toEqual([1, 2]);
        });

        it('respects cap, dropping the oldest end', () => {
            const prepended = mountList({ cap: 2 });

            push({ id: 1, v: '' });
            push({ id: 2, v: '' });
            push({ id: 3, v: '' });

            expect(prepended.result.items.value.map((r) => r.id)).toEqual([
                3, 2,
            ]);

            prepended.unmount();

            const appended = mountList({ cap: 2, prepend: false });

            push({ id: 1, v: '' });
            push({ id: 2, v: '' });
            push({ id: 3, v: '' });

            expect(appended.result.items.value.map((r) => r.id)).toEqual([
                2, 3,
            ]);
        });

        it('dedupes a row arriving on two channels', () => {
            const { result } = mountList({ channel: ['a', 'b'] });

            push({ id: 1, v: 'x' }, 'a');
            push({ id: 1, v: 'x' }, 'b');

            expect(result.items.value).toHaveLength(1);
        });

        it('applies map to the payload', () => {
            const { result } = mountList<{ id: number; name: string }>({
                map: (payload) => ({ id: payload.id, v: `${payload.name}!` }),
            });

            fakeWebSocket.emit(CH, EV, { id: 1, name: 'x' });

            expect(result.items.value).toEqual([{ id: 1, v: 'x!' }]);
        });

        it('lets replaces veto an older row but always adds an unlisted one', () => {
            const { result } = mountList({
                initial: [{ id: 1, v: '5' }],
                replaces: (current, incoming) =>
                    Number(incoming.v) > Number(current.v),
            });

            push({ id: 1, v: '3' });

            expect(result.items.value).toEqual([{ id: 1, v: '5' }]);

            push({ id: 1, v: '7' });

            expect(result.items.value).toEqual([{ id: 1, v: '7' }]);

            push({ id: 2, v: '0' });

            expect(result.items.value.map((r) => r.id)).toEqual([2, 1]);
        });
    });

    describe('pausing', () => {
        it('counts stale instead of applying, and resume() zeroes it', () => {
            const { result } = mountList();

            result.pause();
            push({ id: 1, v: '' });
            push({ id: 2, v: '' });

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
            push({ id: 1, v: '' });
            push({ id: 2, v: '' });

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
            push({ id: 9, v: 'live' });
            result.reseed([{ id: 1, v: 'older' }]);

            expect(result.items.value).toEqual([
                { id: 9, v: 'live' },
                { id: 1, v: 'older' },
            ]);

            done();
            await nextTick();
            result.reseed([{ id: 1, v: 'older' }]);

            expect(result.items.value).toEqual([{ id: 1, v: 'older' }]);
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
            push({ id: 9, v: 'live' });

            dones[0]();
            await nextTick();
            result.reseed([]);

            expect(result.items.value).toEqual([{ id: 9, v: 'live' }]);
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
            push({ id: 9, v: 'live' });

            dones[0]();
            await nextTick();
            result.reseed([]);

            expect(result.items.value).toEqual([{ id: 9, v: 'live' }]);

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
