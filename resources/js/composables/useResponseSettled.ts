import { router } from '@inertiajs/vue3';
import { onUnmounted } from 'vue';

/**
 * Holds client-side visits (`router.replace` and friends) back while a server
 * response is part-way through being applied.
 *
 * Inertia applies a response in steps: `beforeUpdate` fires, the page
 * component resolves, then the page is committed. A client-side visit started
 * in between supersedes it (`CurrentPage.set` in @inertiajs/core 3.11 bails
 * when a newer set has changed its `componentId`), so the response is dropped
 * and the client visit commits the props it read before. An async reload or a
 * deferred prop that lands then is lost for good.
 *
 * The `beforeUpdate` event does not say which visit it belongs to, but
 * responses are applied one at a time, so the window it opens is closed by
 * that response's own outcome: its `success` or `error`, or its `finish` once
 * the visit completed (a dropped or cancelled apply fires only `finish`).
 * Visits still waiting for their response do not hold anything back, and a
 * `finish` from a visit that never got a response (cancelled, interrupted)
 * does not close the window. When no visit is left in flight, nothing can be
 * applying any more, so a stray `finish` cannot leave the window open for
 * good. Client-side visits fire none of these events, so they never hold each
 * other back.
 *
 * A network error also finishes a visit as completed; one that lands inside
 * another response's window settles it early (the race this guards against,
 * not a new one).
 *
 * Listens from setup on (`router.on` is a no-op during SSR), so the calling
 * page adds no mounted hook. The response that mounts the page is past its
 * `beforeUpdate` by then, so it never holds anything back.
 */
export function useResponseSettled(): {
    whenResponsesSettled: (callback: () => void) => void;
} {
    const inFlight = new Set<string>();
    const waiting = new Set<() => void>();
    let applying = false;

    function settle(): void {
        applying = false;

        const callbacks = [...waiting];
        waiting.clear();
        callbacks.forEach((callback) => callback());
    }

    /**
     * Runs the callback now when no response is mid-apply, otherwise once it
     * has been applied. Asking again for a callback that is already waiting
     * does not queue it twice.
     */
    function whenResponsesSettled(callback: () => void): void {
        if (!applying) {
            callback();

            return;
        }

        waiting.add(callback);
    }

    const stopListening = [
        router.on('start', (event) => {
            inFlight.add(event.detail.visit.id);
        }),
        router.on('beforeUpdate', () => {
            applying = true;
        }),
        router.on('success', () => settle()),
        router.on('error', () => settle()),
        router.on('finish', (event) => {
            const visit = event.detail.visit;

            inFlight.delete(visit.id);

            if (applying && (visit.completed || inFlight.size === 0)) {
                settle();
            }
        }),
    ];

    onUnmounted(() => {
        stopListening.forEach((stop) => stop());
        inFlight.clear();
        waiting.clear();
        applying = false;
    });

    return { whenResponsesSettled };
}
