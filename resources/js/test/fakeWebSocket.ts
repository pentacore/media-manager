import type { ChannelLease } from '@/composables/useWebSocket';

type Listener = { event: string; callback: (payload: never) => void };

const channels = new Map<string, Listener[]>();
const reconnectCallbacks = new Set<() => void>();
const connectionCallbacks = new Set<(connected: boolean) => void>();
// Unknown (null) until setConnected(): like production, where a subscriber is
// called back at once only when a connection already exists.
let connected: boolean | null = null;

function acquirePrivateChannel(name: string): ChannelLease {
    const own: Listener[] = [];
    let released = false;

    function listen(
        event: string,
        callback: (payload: never) => void,
    ): ChannelLease {
        const listener: Listener = { event, callback };

        own.push(listener);
        channels.set(name, [...(channels.get(name) ?? []), listener]);

        return lease;
    }

    const lease: ChannelLease = {
        // One runtime implementation, like production; the typed `listen`
        // and the untyped `listenToAny` differ only in their signatures.
        listen: listen as ChannelLease['listen'],
        listenToAny: listen as ChannelLease['listenToAny'],
        release() {
            if (released) {
                return;
            }

            released = true;
            channels.set(
                name,
                (channels.get(name) ?? []).filter((l) => !own.includes(l)),
            );
        },
    };

    return lease;
}

function onReconnect(callback: () => void): () => void {
    reconnectCallbacks.add(callback);

    return () => {
        reconnectCallbacks.delete(callback);
    };
}

function onConnectionChange(
    callback: (connected: boolean) => void,
): () => void {
    connectionCallbacks.add(callback);

    if (connected !== null) {
        callback(connected);
    }

    return () => {
        connectionCallbacks.delete(callback);
    };
}

function currentSocketId(): string | null {
    return null;
}

/**
 * In-memory stand-in for `@/composables/useWebSocket`, with test controls.
 * `onConnectionChange` calls back right away once `setConnected` has been
 * called (as production does when a connection exists), and not before.
 */
export const fakeWebSocket = {
    acquirePrivateChannel,
    onReconnect,
    onConnectionChange,
    currentSocketId,
    /** Delivers a payload to every listener of `event` on `channel`. */
    emit(channel: string, event: string, payload: unknown): void {
        for (const listener of channels.get(channel) ?? []) {
            if (listener.event === event) {
                (listener.callback as (p: unknown) => void)(payload);
            }
        }
    },
    /** Runs the `onReconnect` callbacks. */
    reconnect(): void {
        for (const callback of reconnectCallbacks) {
            callback();
        }
    },
    /** Runs the `onConnectionChange` callbacks. */
    setConnected(next: boolean): void {
        connected = next;

        for (const callback of connectionCallbacks) {
            callback(next);
        }
    },
    listenerCount(channel: string): number {
        return channels.get(channel)?.length ?? 0;
    },
    reset(): void {
        channels.clear();
        reconnectCallbacks.clear();
        connectionCallbacks.clear();
        connected = null;
    },
};

/** For `vi.mock('@/composables/useWebSocket', async () => (await import('@/test/fakeWebSocket')).fakeWebSocketModule())`. */
export function fakeWebSocketModule() {
    return {
        useWebSocket: () => ({
            acquirePrivateChannel,
            onReconnect,
            onConnectionChange,
        }),
        acquirePrivateChannel,
        onReconnect,
        onConnectionChange,
        currentSocketId,
    };
}
