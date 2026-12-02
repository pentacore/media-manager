import { nextTick, onUnmounted, ref } from 'vue';
import type { Ref } from 'vue';
import { useWebSocket } from '@/composables/useWebSocket';
import type {
    BroadcastEventName,
    ChannelLease,
} from '@/composables/useWebSocket';
import type { BroadcastEvents } from '@/typefinder';

/**
 * Turns a broadcast payload into a list row. Optional only when the payload
 * already is a row; otherwise a payload that drifts from the row type would
 * be listed as is.
 */
type RowMapping<T, TPayload> = [TPayload] extends [T]
    ? {
          /**
           * Turns a broadcast payload into a list row. Needed when the
           * page's row carries a per-reader field (a permission) that a
           * broadcast shared by every reader cannot: derive it here, from
           * what the payload does say.
           */
          map?: (payload: TPayload) => T;
      }
    : { map: (payload: TPayload) => T };

export type UseRealtimeListOptions<
    T,
    E extends BroadcastEventName,
> = RealtimeListOptions<T, E> & RowMapping<T, BroadcastEvents[E]>;

interface RealtimeListOptions<T, E extends BroadcastEventName> {
    /** One private channel, or several that feed the same list. */
    channel: string | readonly string[];
    /** The event's `broadcastAs()` name, without the leading `.`. */
    event: E;
    keyField: keyof T;
    initial?: T[];
    cap?: number;
    prepend?: boolean;
    /**
     * Whether an event for a row already listed replaces it (default:
     * always). A list whose rows change after they are first listed (a
     * playback's progress) must pass its rule here, so a broadcast delivered
     * late cannot roll a newer row back. That includes the reconnect buffer:
     * the reseed re-applies the rows kept during a reconnect reload through
     * this rule, and without one a kept row would overwrite the newer row
     * the reload brought. Lists whose rows never change (log entries) need
     * none. A row not yet listed is always added.
     */
    replaces?: (current: T, incoming: T) => boolean;
    /**
     * Whether an event that arrives while paused counts toward `staleCount`
     * (default: always). A list paused on a view that no event can ever join
     * (a batch's own rows) returns false, so no "N new" notice is raised.
     */
    countsAsStale?: (payload: BroadcastEvents[E]) => boolean;
    /**
     * Re-reads the list's rows from the server (the page's own refresh, whose
     * prop watcher reseeds the list). Given, it runs once when a dropped
     * Reverb connection comes back, since events sent meanwhile were lost.
     * A paused list remembers the missed reconnect and refreshes on
     * `resume()` instead; a reconnect never counts toward `staleCount`.
     *
     * A reconnect refresh passes `done`: call it when the reload finishes (a
     * router visit's `onFinish`). Rows that arrive while the reload is in
     * flight are kept and re-applied onto the reseed, since the response
     * predates them; `done` ends that window (also for a failed reload,
     * which brings no reseed); with two reloads pending it ends when the last
     * finishes. A refresh should always call `done`; one that never does
     * (a reload Inertia drops without an `onFinish`) is closed after
     * {@link RECONNECT_RELOAD_TIMEOUT_MS}, so the buffer cannot grow without
     * end or leak into a later reseed. A list whose rows change must also
     * pass `replaces`, since the reseed re-applies the buffer through it.
     */
    refresh?: (done: () => void) => void;
}

/**
 * How long a reconnect reload may stay open before its window is closed as
 * if `done` had been called. A healthy reload finishes in well under a
 * second; this only catches a refresh that never calls `done`.
 */
export const RECONNECT_RELOAD_TIMEOUT_MS = 30_000;

export interface UseRealtimeList<T> {
    items: Ref<T[]>;
    staleCount: Ref<number>;
    /**
     * A reconnect happened while paused: events sent meanwhile were lost and
     * the list cannot count them. The page shows a notice; `resume()` and
     * `reseed()` clear it.
     */
    missedReconnect: Ref<boolean>;
    isPaused: Ref<boolean>;
    pause: () => void;
    resume: () => void;
    reseed: (rows: T[]) => void;
    subscribe: () => void;
    unsubscribe: () => void;
}

/**
 * Generic list-of-T realtime channel binding. On each broadcast event (from
 * any of its channels), upserts by `keyField` (replace existing OR
 * prepend/append new) and respects an optional `cap`. A row that arrives on
 * two channels is stored once. While paused (e.g. while the page has an
 * active filter the broadcast payload can't be checked against), incoming
 * events bump `staleCount` instead — the page is expected to render a
 * "N new entries" affordance that calls back into a refresh.
 */
export function useRealtimeList<T, E extends BroadcastEventName>(
    options: UseRealtimeListOptions<T, E>,
): UseRealtimeList<T>;
export function useRealtimeList<T, E extends BroadcastEventName>({
    channel,
    event,
    keyField,
    initial = [],
    cap,
    prepend = true,
    map,
    replaces,
    countsAsStale,
    refresh,
}: RealtimeListOptions<T, E> & {
    map?: (payload: BroadcastEvents[E]) => T;
}): UseRealtimeList<T> {
    const { acquirePrivateChannel, onReconnect } = useWebSocket();
    const channels: string[] =
        typeof channel === 'string' ? [channel] : [...channel];
    const items = ref<T[]>([...initial]) as Ref<T[]>;
    const staleCount = ref(0);
    const isPaused = ref(false);
    let leases: ChannelLease[] = [];
    let stopReconnect: (() => void) | null = null;
    // A reconnect that happened while paused: resume() refreshes once for it.
    const missedReconnect = ref(false);
    // A reconnect reload is in flight: rows that arrive meanwhile are kept in
    // `buffered` and re-applied by the reseed that carries the (older) response.
    let pendingReloads = 0;
    let buffered: T[] = [];
    // Bumped by unsubscribe(): a `done` from before it must not count.
    let generation = 0;
    // The safety timers of the reloads still pending, cleared by endReload().
    const reloadTimers = new Set<ReturnType<typeof setTimeout>>();

    function upsert(row: T): void {
        const key = row[keyField];
        const existingIndex = items.value.findIndex(
            (item) => item[keyField] === key,
        );

        if (existingIndex >= 0) {
            if (replaces && !replaces(items.value[existingIndex], row)) {
                return;
            }

            items.value[existingIndex] = row;

            return;
        }

        if (prepend) {
            items.value.unshift(row);
        } else {
            items.value.push(row);
        }

        if (cap !== undefined && items.value.length > cap) {
            if (prepend) {
                items.value.length = cap;
            } else {
                items.value.shift();
            }
        }
    }

    function receive(payload: BroadcastEvents[E]): void {
        if (isPaused.value) {
            if (countsAsStale === undefined || countsAsStale(payload)) {
                staleCount.value += 1;
            }

            return;
        }

        // RowMapping makes `map` required unless the payload is a row.
        const row = map ? map(payload) : (payload as unknown as T);

        upsert(row);

        if (pendingReloads > 0) {
            buffered = buffered.filter(
                (kept) => kept[keyField] !== row[keyField],
            );
            buffered.push(row);
        }
    }

    function endReload(): void {
        reloadTimers.forEach((timer) => clearTimeout(timer));
        reloadTimers.clear();
        pendingReloads = 0;
        buffered = [];
        generation += 1;
    }

    function reloadAfterReconnect(): void {
        if (!refresh) {
            return;
        }

        // A second reconnect while one reload is in flight keeps the buffer:
        // the window closes only when no reconnect reload is pending.
        pendingReloads += 1;

        const startedIn = generation;
        let finished = false;

        // `done` and the safety timer share this path; whichever comes first
        // closes this reload's share of the window, the other is a no-op.
        function finish(): void {
            if (finished) {
                return;
            }

            finished = true;
            clearTimeout(timer);
            reloadTimers.delete(timer);

            // The prop watcher that reseeds flushes after the visit's
            // success; wait for it so a successful reload applies the buffer.
            void nextTick(() => {
                if (startedIn !== generation) {
                    return;
                }

                pendingReloads -= 1;

                if (pendingReloads === 0) {
                    buffered = [];
                }
            });
        }

        const timer = setTimeout(finish, RECONNECT_RELOAD_TIMEOUT_MS);
        reloadTimers.add(timer);

        refresh(finish);
    }

    function catchUp(): void {
        if (isPaused.value) {
            missedReconnect.value = true;

            return;
        }

        reloadAfterReconnect();
    }

    function subscribe(): void {
        if (leases.length > 0) {
            return;
        }

        leases = channels.map((name) =>
            acquirePrivateChannel(name).listen(`.${event}`, receive),
        );

        if (refresh) {
            stopReconnect = onReconnect(catchUp);
        }
    }

    function unsubscribe(): void {
        leases.forEach((lease) => lease.release());
        leases = [];
        stopReconnect?.();
        stopReconnect = null;
        missedReconnect.value = false;
        endReload();
    }

    function pause(): void {
        isPaused.value = true;
    }

    function resume(): void {
        isPaused.value = false;
        staleCount.value = 0;

        if (missedReconnect.value) {
            missedReconnect.value = false;
            reloadAfterReconnect();
        }
    }

    /**
     * Replace the list with fresh server rows. The once-at-setup `initial`
     * seed goes stale when a reload or a `preserveState` visit (pagination)
     * replaces the prop without a remount, so callers must reseed from a
     * watcher on the prop or the list renders rows from a previous page. A
     * filter change is a full visit that remounts the page and reseeds
     * through `initial`.
     */
    function reseed(rows: T[]): void {
        items.value = [...rows];

        if (pendingReloads > 0) {
            buffered.forEach(upsert);
        }

        staleCount.value = 0;
        missedReconnect.value = false;
    }

    onUnmounted(unsubscribe);

    return {
        items,
        staleCount,
        missedReconnect,
        isPaused,
        pause,
        resume,
        reseed,
        subscribe,
        unsubscribe,
    };
}
