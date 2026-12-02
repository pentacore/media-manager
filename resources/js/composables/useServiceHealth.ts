import { onUnmounted, reactive } from 'vue';
import { useWebSocket } from '@/composables/useWebSocket';
import type { ChannelLease } from '@/composables/useWebSocket';
import type { BroadcastEvents } from '@/typefinder';

export type ServiceStatus = BroadcastEvents['ServiceHealthChanged'];

export type ServiceVersionInfo = BroadcastEvents['ServiceLatestVersionFetched'];

export type ServiceLifecycleSnapshot =
    BroadcastEvents['ServiceConnectionUpserted'];

export interface UseServiceHealth {
    services: Record<number, ServiceStatus>;
    versions: Record<number, ServiceVersionInfo>;
    lifecycle: Record<number, ServiceLifecycleSnapshot>;
    deletedIds: Set<number>;
    subscribe: () => void;
    unsubscribe: () => void;
}

export function useServiceHealth(): UseServiceHealth {
    const { acquirePrivateChannel } = useWebSocket();
    const services = reactive<Record<number, ServiceStatus>>({});
    const versions = reactive<Record<number, ServiceVersionInfo>>({});
    const lifecycle = reactive<Record<number, ServiceLifecycleSnapshot>>({});
    const deletedIds = reactive<Set<number>>(new Set());

    let lease: ChannelLease | null = null;

    function subscribe(): void {
        // Same guard as the sibling composables: a second call would stack
        // duplicate listeners on the shared channel.
        if (lease) {
            return;
        }

        lease = acquirePrivateChannel('services')
            .listen('.ServiceHealthChanged', (event) => {
                services[event.id] = event;
            })
            .listen('.ServiceLatestVersionFetched', (event) => {
                versions[event.id] = event;
            })
            .listen('.ServiceConnectionUpserted', (event) => {
                lifecycle[event.id] = event;
                deletedIds.delete(event.id);
            })
            .listen('.ServiceConnectionDeleted', (event) => {
                deletedIds.add(event.id);
                delete services[event.id];
                delete versions[event.id];
                delete lifecycle[event.id];
            });
    }

    function unsubscribe(): void {
        lease?.release();
        lease = null;
    }

    onUnmounted(unsubscribe);

    return {
        services,
        versions,
        lifecycle,
        deletedIds,
        subscribe,
        unsubscribe,
    };
}
