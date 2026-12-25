<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { AlertTriangle, ExternalLink, Loader2, RefreshCcw } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import LibraryActivityController from '@/actions/App/Http/Controllers/Library/ActivityController';
import { BulkActionBar, BulkCheckbox, BulkSelectAll } from '@/components/bulk';
import { QueueRowMenu } from '@/components/library-actions';
import { PageHeader, PhoneCardList, Pill, SvcChip } from '@/components/mm';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { DropdownMenuItem } from '@/components/ui/dropdown-menu';
import { Skeleton } from '@/components/ui/skeleton';
import { useBulkSelection } from '@/composables/useBulkSelection';
import { useCan } from '@/composables/useCan';
import { useConfirm } from '@/composables/useConfirm';
import {
    focusAfterBulk,
    returnFocusToBulkMenu,
    rowMenuFocusKeeper,
    submitBulk,
} from '@/lib/bulk';
import { formatBytes } from '@/lib/format';
import { focusedMenuTrigger, returnFocusTo } from '@/lib/pageHeader';
import { dashboard } from '@/routes';
import type { ManualImportCandidatesRequestQuery } from '@/typefinder';

interface QueueRow {
    id: number;
    service: 'sonarr' | 'radarr';
    service_connection_id: number;
    service_url: string;
    title: string | null;
    subtitle: string | null;
    status: string | null;
    tracked_status: string | null;
    tracked_state: string | null;
    protocol: string | null;
    download_client: string | null;
    size: number | null;
    sizeleft: number | null;
    timeleft: string | null;
    estimated_completion_time: string | null;
    error_message: string | null;
    status_messages: { title: string; messages: string[] }[];
    added: string | null;
    quality: string | null;
    download_id: string | null;
}

interface QueuePayload {
    rows: QueueRow[];
    errors: string[];
    services: { sonarr?: boolean; radarr?: boolean };
}

type ArrService = 'sonarr' | 'radarr';

interface HistoryRow {
    id: number;
    service: ArrService;
    service_url: string;
    event_type: string | null;
    title: string | null;
    subtitle: string | null;
    source_title: string | null;
    quality: string | null;
    download_client: string | null;
    date: string | null;
}

interface HistoryPayload {
    service: ArrService;
    configured: boolean;
    connection_id: number | null;
    rows: HistoryRow[];
    page: number;
    page_size: number;
    total: number;
    error: string | null;
}

interface HistoryFilters {
    service: ArrService;
    page: number;
    active: boolean;
}

interface ManualImportEpisode {
    season: number | null;
    episode: number | null;
    title: string | null;
}

interface ManualImportRejection {
    reason: string;
    type: string | null;
}

interface ManualImportCandidate {
    path: string | null;
    name: string | null;
    size: number | null;
    quality: string | null;
    release_group: string | null;
    languages: string[];
    rejections: ManualImportRejection[];
    mapped: boolean;
    sample: boolean;
    series_title?: string | null;
    season?: number | null;
    episodes?: ManualImportEpisode[];
    movie_title?: string | null;
    movie_year?: number | null;
}

const props = defineProps<{
    queue?: QueuePayload;
    history?: HistoryPayload;
    historyFilters: HistoryFilters;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Media', href: dashboard().url },
            {
                title: 'Grab queue',
                href: LibraryActivityController.queue.url(),
            },
        ],
    },
});

const { isAdmin } = useCan();

const refreshing = ref(false);
const serviceFilter = ref<'all' | 'sonarr' | 'radarr'>('all');
const activeTab = ref<'queue' | 'history'>(
    props.historyFilters.active ? 'history' : 'queue',
);

const historyLastPage = computed(() =>
    Math.max(
        1,
        Math.ceil(
            (props.history?.total ?? 0) / (props.history?.page_size || 50),
        ),
    ),
);

function showHistory(service: ArrService, page = 1): void {
    router.get(
        LibraryActivityController.queue.url({
            query: { history_service: service, history_page: page },
        }),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            only: ['history', 'historyFilters'],
        },
    );
}

const { confirm } = useConfirm();
const markingFailed = ref<number | null>(null);

async function markFailed(row: HistoryRow): Promise<void> {
    const connectionId = props.history?.connection_id ?? null;

    if (connectionId === null || markingFailed.value !== null) {
        return;
    }

    const confirmed = await confirm({
        title: `Mark "${row.title ?? 'this grab'}" as failed?`,
        description:
            'The release is blocklisted, and a new search runs if "Redownload failed" is on.',
        confirmLabel: 'Mark failed',
        destructive: true,
    });

    // Re-check the guard: another mark may have started while the dialog was open.
    if (!confirmed || markingFailed.value !== null) {
        return;
    }

    markingFailed.value = row.id;
    router.post(
        LibraryActivityController.markHistoryFailed.url({
            service: row.service,
            id: row.id,
        }),
        { service_connection_id: connectionId },
        {
            // Keep the History tab open; the redirect back reloads the
            // deferred history page on its own.
            preserveState: true,
            preserveScroll: true,
            onFinish: () => {
                markingFailed.value = null;
            },
        },
    );
}

function eventVariant(
    eventType: string | null,
): 'ok' | 'warn' | 'danger' | 'info' | 'default' {
    switch (eventType) {
        case 'downloadFolderImported':
        case 'movieFolderImported':
            return 'ok';
        case 'downloadFailed':
            return 'danger';
        case 'downloadIgnored':
        case 'episodeFileDeleted':
        case 'movieFileDeleted':
            return 'warn';
        case 'grabbed':
            return 'info';
        default:
            return 'default';
    }
}

function eventLabel(eventType: string | null): string {
    if (!eventType) {
        return '—';
    }

    switch (eventType) {
        case 'downloadFolderImported':
        case 'movieFolderImported':
            return 'imported';
        case 'episodeFileDeleted':
            return 'episode deleted';
        case 'movieFileDeleted':
            return 'movie deleted';
        case 'downloadFailed':
            return 'failed';
        case 'downloadIgnored':
            return 'ignored';
    }

    return eventType
        .replace(/([A-Z])/g, ' $1')
        .toLowerCase()
        .trim();
}

function formatDate(iso: string | null): string {
    if (!iso) {
        return '—';
    }

    const d = new Date(iso);

    return d.toLocaleString([], {
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    });
}
const acting = ref<string | null>(null);

function actionKey(row: QueueRow, verb: string): string {
    return `${row.service}-${row.id}-${verb}`;
}

/** A remove or blocklist for this queue item is in flight. */
function isRemoving(row: QueueRow): boolean {
    return (
        acting.value === actionKey(row, 'remove') ||
        acting.value === actionKey(row, 'block')
    );
}

/** Every queue row's ⋯: the table's on desktop, the cards' on a phone. */
const QUEUE_ROW_MENU_SELECTOR = '[data-queue-row-menu], [data-queue-card-menu]';

async function forceGrab(row: QueueRow): Promise<void> {
    const trigger = focusedMenuTrigger();
    const confirmed = await confirm({
        title: `Force grab "${row.title ?? 'this item'}" now?`,
        description: 'This bypasses the RSS sync delay.',
        confirmLabel: 'Grab now',
        onCloseAutoFocus: (event) => returnFocusTo(event, trigger),
    });

    if (!confirmed) {
        return;
    }

    const keepFocus = rowMenuFocusKeeper(trigger, QUEUE_ROW_MENU_SELECTOR);
    const key = actionKey(row, 'grab');
    acting.value = key;
    router.post(
        LibraryActivityController.grabQueueItem.url({
            service: row.service,
            id: row.id,
        }),
        { service_connection_id: row.service_connection_id },
        {
            preserveScroll: true,
            onSuccess: () =>
                router.reload({ only: ['queue'], onFinish: keepFocus }),
            onFinish: () => {
                if (acting.value === key) {
                    acting.value = null;
                }

                keepFocus();
            },
        },
    );
}

async function removeQueueItem(
    row: QueueRow,
    verb: 'remove' | 'block',
): Promise<void> {
    const title = row.title ?? 'this item';
    const trigger = focusedMenuTrigger();
    const onCloseAutoFocus = (event: Event): void =>
        returnFocusTo(event, trigger);
    const confirmed = await confirm(
        verb === 'block'
            ? {
                  title: `Remove "${title}" and blocklist the release?`,
                  description: 'A fresh search runs afterwards.',
                  confirmLabel: 'Blocklist & retry',
                  destructive: true,
                  onCloseAutoFocus,
              }
            : {
                  title: `Remove "${title}" from the grab queue?`,
                  confirmLabel: 'Remove',
                  destructive: true,
                  onCloseAutoFocus,
              },
    );

    if (!confirmed) {
        return;
    }

    const keepFocus = rowMenuFocusKeeper(trigger, QUEUE_ROW_MENU_SELECTOR);
    const key = actionKey(row, verb);
    acting.value = key;
    router.post(
        LibraryActivityController.removeQueueItem.url({
            service: row.service,
            id: row.id,
        }),
        { verb, service_connection_id: row.service_connection_id },
        {
            preserveScroll: true,
            onSuccess: () =>
                router.reload({ only: ['queue'], onFinish: keepFocus }),
            onFinish: () => {
                if (acting.value === key) {
                    acting.value = null;
                }

                keepFocus();
            },
        },
    );
}

// Manual import dialog state.
const importingRow = ref<QueueRow | null>(null);
const importLoading = ref(false);
const importError = ref<string | null>(null);
const importCandidates = ref<ManualImportCandidate[]>([]);
const importSubmitting = ref(false);
const importSelected = ref<Set<string>>(new Set());
/** Bumped per open and close, so a late answer never fills another row's dialog. */
let importLoadSeq = 0;

function openManualImport(row: QueueRow): void {
    if (!row.download_id) {
        return;
    }

    const seq = ++importLoadSeq;
    importingRow.value = row;
    importCandidates.value = [];
    importSelected.value = new Set();
    importError.value = null;
    importLoading.value = true;

    fetch(
        LibraryActivityController.manualImportCandidates.url(
            {
                service: row.service,
                downloadId: row.download_id,
            },
            {
                query: {
                    service_connection_id: row.service_connection_id,
                } satisfies ManualImportCandidatesRequestQuery,
            },
        ),
        { headers: { Accept: 'application/json' }, credentials: 'same-origin' },
    )
        .then(async (response) => {
            const body = await response.json();

            if (seq !== importLoadSeq) {
                return;
            }

            if (!response.ok) {
                importError.value =
                    body.error ?? `Request failed (${response.status})`;

                return;
            }

            importCandidates.value = body.candidates ?? [];
            importSelected.value = new Set(
                importCandidates.value
                    .filter((c) => c.path && c.mapped && !c.sample)
                    .map((c) => c.path as string),
            );
        })
        .catch((error: unknown) => {
            if (seq !== importLoadSeq) {
                return;
            }

            importError.value =
                error instanceof Error ? error.message : 'Network error';
        })
        .finally(() => {
            if (seq === importLoadSeq) {
                importLoading.value = false;
            }
        });
}

function closeManualImport(): void {
    if (importSubmitting.value) {
        return;
    }

    importLoadSeq++;
    importLoading.value = false;
    importingRow.value = null;
    importCandidates.value = [];
    importError.value = null;
}

function submitManualImport(): void {
    const row = importingRow.value;

    if (!row || !row.download_id) {
        return;
    }

    importSubmitting.value = true;
    router.post(
        LibraryActivityController.executeManualImport.url({
            service: row.service,
        }),
        {
            download_id: row.download_id,
            service_connection_id: row.service_connection_id,
            excluded_paths: importCandidates.value
                .filter((c) => c.path && !importSelected.value.has(c.path))
                .map((c) => c.path),
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                importingRow.value = null;
                router.reload({ only: ['queue'] });
            },
            onFinish: () => {
                importSubmitting.value = false;
            },
        },
    );
}

function toggleImportCandidate(path: string, checked: boolean): void {
    const next = new Set(importSelected.value);

    if (checked) {
        next.add(path);
    } else {
        next.delete(path);
    }

    importSelected.value = next;
}

function candidateLabel(candidate: ManualImportCandidate): string {
    if (candidate.series_title) {
        const ep = (candidate.episodes ?? [])
            .map((e) =>
                e.season !== null && e.episode !== null
                    ? `S${String(e.season).padStart(2, '0')}E${String(e.episode).padStart(2, '0')}`
                    : '',
            )
            .filter(Boolean)
            .join(', ');

        return ep
            ? `${candidate.series_title} · ${ep}`
            : (candidate.series_title ?? '');
    }

    if (candidate.movie_title) {
        return candidate.movie_year
            ? `${candidate.movie_title} (${candidate.movie_year})`
            : candidate.movie_title;
    }

    return candidate.name ?? '—';
}

function refresh(): void {
    if (refreshing.value) {
        return;
    }

    refreshing.value = true;
    router.reload({
        only: activeTab.value === 'queue' ? ['queue'] : ['history'],
        onFinish: () => {
            refreshing.value = false;
        },
    });
}

function progress(row: QueueRow): number {
    if (!row.size || row.size <= 0) {
        return 0;
    }

    const done = row.size - (row.sizeleft ?? 0);

    return Math.max(0, Math.min(100, Math.round((done / row.size) * 100)));
}

function trackedVariant(row: QueueRow): 'ok' | 'warn' | 'danger' | 'info' {
    if (row.tracked_status === 'warning') {
        return 'warn';
    }

    if (row.tracked_status === 'error') {
        return 'danger';
    }

    if (
        row.tracked_state === 'importBlocked' ||
        row.tracked_state === 'importPending'
    ) {
        return 'warn';
    }

    return row.tracked_state === 'imported' ? 'ok' : 'info';
}

function statusLabel(row: QueueRow): string {
    const raw = row.tracked_state ?? row.status ?? 'unknown';

    switch (raw) {
        case 'importPending':
            return 'import pending';
        case 'importBlocked':
            return 'import blocked';
        case 'importing':
            return 'importing';
        case 'imported':
            return 'imported';
        case 'failedPending':
            return 'failed pending';
        case 'downloadClientUnavailable':
            return 'client offline';
        case 'downloading':
            return 'downloading';
        case 'queued':
            return 'queued';
        case 'paused':
            return 'paused';
        case 'completed':
            return 'completed';
        case 'failed':
            return 'failed';
        case 'warning':
            return 'warning';
        case 'delay':
            return 'delayed';
        case 'fallback':
            return 'fallback';
        case 'ignored':
            return 'ignored';
    }

    return raw
        .replace(/([A-Z])/g, ' $1')
        .toLowerCase()
        .trim();
}

function timeleftLabel(row: QueueRow): string {
    if (row.status === 'completed' || (row.sizeleft ?? 0) === 0) {
        return '—';
    }

    return row.timeleft ?? '—';
}

const filteredRows = computed<QueueRow[]>(() => {
    const all = props.queue?.rows ?? [];

    if (serviceFilter.value === 'all') {
        return all;
    }

    return all.filter((row) => row.service === serviceFilter.value);
});

// Queue ids are per service and per instance: bulk works on one service at a
// time, pinned to the connection its rows came from — same as the row menu.
const bulkService = computed<'sonarr' | 'radarr' | null>(() =>
    isAdmin.value &&
    activeTab.value === 'queue' &&
    serviceFilter.value !== 'all'
        ? serviceFilter.value
        : null,
);

// Every row of one service comes from the same connection.
const bulkConnectionId = computed<number | null>(() =>
    bulkService.value === null
        ? null
        : (filteredRows.value.find((row) => row.service === bulkService.value)
              ?.service_connection_id ?? null),
);

const {
    ids: selectedQueueIds,
    count: selectedQueueCount,
    isSelected: isQueueSelected,
    toggle: toggleQueue,
    setAll: setAllQueue,
    clear: clearQueueSelection,
    retain: retainQueue,
} = useBulkSelection<number>([serviceFilter, activeTab, bulkConnectionId]);

const queuePageIds = computed<number[]>(() =>
    bulkService.value === null ? [] : filteredRows.value.map((row) => row.id),
);

watch(queuePageIds, (ids) => retainQueue(ids));

const selectedQueueOnPage = computed(
    () => queuePageIds.value.filter((id) => isQueueSelected(id)).length,
);

const queueBulkBusy = ref(false);
const queueBulkConfirm = ref<'remove' | 'blocklist' | null>(null);

// A refresh can empty the selection while the confirm is open: close it
// rather than let Confirm send an empty id list.
watch(selectedQueueCount, (count) => {
    if (count === 0) {
        queueBulkConfirm.value = null;
    }
});

async function runQueueBulk(): Promise<void> {
    const action = queueBulkConfirm.value;

    if (
        action === null ||
        queueBulkBusy.value ||
        bulkService.value === null ||
        bulkConnectionId.value === null
    ) {
        return;
    }

    queueBulkBusy.value = true;
    const summary = await submitBulk(
        LibraryActivityController.bulkQueue.url(),
        {
            service: bulkService.value,
            service_connection_id: bulkConnectionId.value,
            ids: selectedQueueIds.value,
            action,
        },
    );
    queueBulkBusy.value = false;
    queueBulkConfirm.value = null;

    if (summary) {
        clearQueueSelection();
        focusAfterBulk();
        router.reload({ only: ['queue'] });
    }
}
</script>

<template>
    <Head title="Grab queue" />

    <div class="flex flex-col gap-4 p-5">
        <!-- Hero -->
        <PageHeader>
            <template #title>
                <h1
                    class="text-[22px] leading-tight font-semibold tracking-tight"
                >
                    Grab queue
                </h1>
            </template>
            <template #description>
                <p
                    v-if="activeTab === 'queue'"
                    class="mt-1 max-w-[640px] text-[13px] text-muted-foreground"
                >
                    Combined Sonarr + Radarr download queue. Stuck imports
                    surface here with their tracked state so you can act before
                    falling behind.
                </p>
                <p
                    v-else
                    class="mt-1 max-w-[640px] text-[13px] text-muted-foreground"
                >
                    Grabs, imports, deletions and failures, newest first — one
                    service at a time.
                </p>
            </template>
            <template #filters>
                <div
                    class="scrollbar-none inline-flex h-7 max-w-full items-center overflow-x-auto overflow-y-hidden rounded-md border border-border bg-card p-0.5 touch:h-auto"
                    role="tablist"
                    aria-label="Activity view"
                    data-filter-strip
                >
                    <button
                        v-for="tab in ['queue', 'history'] as const"
                        :key="tab"
                        type="button"
                        :data-activity-tab="tab"
                        :class="[
                            'inline-flex h-6 shrink-0 items-center rounded-[4px] px-2.5 text-[11.5px] font-medium capitalize transition-colors outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset touch:h-10 touch:min-w-10 touch:justify-center',
                            activeTab === tab
                                ? 'bg-accent text-accent-foreground'
                                : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                        ]"
                        @click="activeTab = tab"
                    >
                        {{ tab }}
                    </button>
                </div>
                <div
                    v-if="activeTab === 'queue'"
                    class="scrollbar-none inline-flex h-7 max-w-full items-center overflow-x-auto overflow-y-hidden rounded-md border border-border bg-card p-0.5 touch:h-auto"
                    role="tablist"
                    data-filter-strip
                >
                    <button
                        v-for="value in ['all', 'sonarr', 'radarr'] as const"
                        :key="value"
                        type="button"
                        :data-service-filter="value"
                        :class="[
                            'inline-flex h-6 shrink-0 items-center rounded-[4px] px-2 text-[11.5px] font-medium transition-colors outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset touch:h-10 touch:min-w-10 touch:justify-center',
                            serviceFilter === value
                                ? 'bg-accent text-accent-foreground'
                                : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                        ]"
                        @click="serviceFilter = value"
                    >
                        {{ value === 'all' ? 'All' : value }}
                    </button>
                </div>
            </template>
            <template #primaryAction>
                <Button
                    variant="outline"
                    size="sm"
                    class="h-7 gap-1.5 text-xs"
                    data-activity-refresh
                    :disabled="refreshing"
                    @click="refresh"
                >
                    <RefreshCcw
                        class="size-3.5"
                        :class="{ 'animate-spin': refreshing }"
                    />Refresh
                </Button>
            </template>
        </PageHeader>

        <!-- Queue tab -->
        <template v-if="activeTab === 'queue'">
            <!-- Errors -->
            <div
                v-if="queue && queue.errors.length > 0"
                class="border-warn/30 bg-warn/10 text-warn rounded-md border px-3 py-2 text-[12px]"
            >
                <div v-for="(error, index) in queue.errors" :key="index">
                    {{ error }}
                </div>
            </div>

            <!-- Loading -->
            <div v-if="!queue" class="space-y-2">
                <Skeleton v-for="n in 5" :key="n" class="h-14 w-full" />
            </div>

            <!-- Empty -->
            <div
                v-else-if="filteredRows.length === 0"
                class="rounded-xl border border-border bg-card px-4 py-10 text-center text-sm text-muted-foreground"
            >
                <template
                    v-if="!queue.services.sonarr && !queue.services.radarr"
                >
                    No active Sonarr or Radarr connection configured.
                </template>
                <template v-else>
                    Nothing in the grab queue right now — both services are
                    caught up.
                </template>
            </div>

            <template v-else>
                <p
                    v-if="isAdmin && bulkService === null"
                    class="text-[12px] text-muted-foreground"
                    data-queue-bulk-hint
                >
                    Pick Sonarr or Radarr above to select queue items in bulk.
                </p>

                <!-- Rows -->
                <div
                    class="overflow-hidden rounded-xl border border-border bg-card max-sm:hidden"
                >
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-[13px]">
                            <thead>
                                <tr>
                                    <th
                                        v-if="bulkService !== null"
                                        class="w-8 border-b border-border bg-card px-3 py-2"
                                    >
                                        <BulkSelectAll
                                            hide-label
                                            :selected-count="
                                                selectedQueueOnPage
                                            "
                                            :page-count="queuePageIds.length"
                                            :disabled="queueBulkBusy"
                                            @toggle="
                                                (value) =>
                                                    setAllQueue(
                                                        queuePageIds,
                                                        value,
                                                    )
                                            "
                                        />
                                    </th>
                                    <th
                                        v-for="header in [
                                            'Service',
                                            'Title',
                                            'Quality',
                                            'State',
                                            'Size',
                                            'Time left',
                                            '',
                                        ]"
                                        :key="header"
                                        class="border-b border-border bg-card px-3 py-2 text-left text-[11.5px] font-medium tracking-[0.05em] text-muted-foreground uppercase"
                                    >
                                        {{ header }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="row in filteredRows"
                                    :key="`${row.service}-${row.id}`"
                                    :data-queue-row="`${row.service}-${row.id}`"
                                    class="border-b border-border last:border-b-0 hover:bg-bg-hover"
                                >
                                    <td
                                        v-if="bulkService !== null"
                                        class="px-3 py-2.5"
                                    >
                                        <BulkCheckbox
                                            :checked="isQueueSelected(row.id)"
                                            :disabled="queueBulkBusy"
                                            :label="`Select ${row.title ?? 'queue item'}`"
                                            :data-bulk-select="row.id"
                                            @update:checked="
                                                (value) =>
                                                    toggleQueue(row.id, value)
                                            "
                                        />
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <SvcChip :id="row.service" />
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <div class="font-medium">
                                            {{ row.title ?? '—' }}
                                        </div>
                                        <div
                                            v-if="row.subtitle"
                                            class="text-[11.5px] text-muted-foreground"
                                        >
                                            {{ row.subtitle }}
                                        </div>
                                        <div
                                            v-if="row.error_message"
                                            class="mt-1 text-[11.5px] text-destructive"
                                        >
                                            {{ row.error_message }}
                                        </div>
                                        <div
                                            v-for="(
                                                message, mi
                                            ) in row.status_messages"
                                            :key="mi"
                                            class="text-warn mt-1 text-[11.5px]"
                                            data-queue-status-message
                                        >
                                            <span
                                                v-if="
                                                    message.title.trim() !== ''
                                                "
                                                class="font-medium"
                                                data-queue-status-title
                                                >{{ message.title }}:</span
                                            >
                                            {{ message.messages.join('; ') }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2.5 text-[12px]">
                                        {{ row.quality ?? '—' }}
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <Pill :variant="trackedVariant(row)">
                                            {{ statusLabel(row) }}
                                        </Pill>
                                    </td>
                                    <td
                                        class="font-mono-tabular px-3 py-2.5 text-right text-[12px]"
                                    >
                                        <div>{{ formatBytes(row.size) }}</div>
                                        <div
                                            class="text-[11px] text-muted-foreground"
                                        >
                                            {{ progress(row) }}%
                                        </div>
                                    </td>
                                    <td
                                        class="font-mono-tabular px-3 py-2.5 text-right text-[12px]"
                                    >
                                        {{ timeleftLabel(row) }}
                                    </td>
                                    <td class="px-3 py-2.5 text-right">
                                        <div
                                            class="flex items-center justify-end gap-1"
                                        >
                                            <a
                                                :href="`${row.service_url}/activity/queue`"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 text-[12px] text-muted-foreground hover:text-foreground"
                                            >
                                                <ExternalLink
                                                    class="size-3.5"
                                                />Open
                                            </a>
                                            <QueueRowMenu
                                                v-if="isAdmin"
                                                variant="row"
                                                :title="row.title"
                                                :can-manual-import="
                                                    !!row.download_id
                                                "
                                                :busy="isRemoving(row)"
                                                @grab="forceGrab(row)"
                                                @manual-import="
                                                    openManualImport(row)
                                                "
                                                @remove="
                                                    (verb) =>
                                                        removeQueueItem(
                                                            row,
                                                            verb,
                                                        )
                                                "
                                            />
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <PhoneCardList
                    :items="filteredRows"
                    :item-key="(row) => `${row.service}-${row.id}`"
                    label="Grab queue"
                    data-queue-cards
                >
                    <template #card="{ item: row }">
                        <div
                            class="flex flex-col gap-2"
                            :data-queue-card="`${row.service}-${row.id}`"
                        >
                            <div class="flex items-start gap-3">
                                <BulkCheckbox
                                    v-if="bulkService !== null"
                                    class="pt-0.5"
                                    :checked="isQueueSelected(row.id)"
                                    :disabled="queueBulkBusy"
                                    :label="`Select ${row.title ?? 'queue item'}`"
                                    :data-queue-card-select="row.id"
                                    @update:checked="
                                        (value) => toggleQueue(row.id, value)
                                    "
                                />
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="font-medium break-words"
                                        data-queue-card-title
                                    >
                                        {{ row.title ?? '—' }}
                                    </div>
                                    <div
                                        v-if="row.subtitle"
                                        class="text-[11.5px] break-words text-muted-foreground"
                                    >
                                        {{ row.subtitle }}
                                    </div>
                                    <div
                                        v-if="row.error_message"
                                        class="mt-1 text-[11.5px] break-words text-destructive"
                                    >
                                        {{ row.error_message }}
                                    </div>
                                    <div
                                        v-for="(
                                            message, mi
                                        ) in row.status_messages"
                                        :key="mi"
                                        class="text-warn mt-1 text-[11.5px] break-words"
                                    >
                                        <span
                                            v-if="message.title.trim() !== ''"
                                            class="font-medium"
                                            >{{ message.title }}:</span
                                        >
                                        {{ message.messages.join('; ') }}
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[12px] text-muted-foreground"
                            >
                                <SvcChip :id="row.service" />
                                <Pill :variant="trackedVariant(row)">{{
                                    statusLabel(row)
                                }}</Pill>
                                <span>{{ row.quality ?? '—' }}</span>
                                <span class="font-mono-tabular"
                                    >{{ formatBytes(row.size) }} ·
                                    {{ progress(row) }}%</span
                                >
                                <span class="font-mono-tabular">{{
                                    timeleftLabel(row)
                                }}</span>
                            </div>
                            <div class="flex items-center justify-end gap-2">
                                <Button
                                    as-child
                                    variant="outline"
                                    size="sm"
                                    class="h-9 gap-1.5 text-xs"
                                    data-queue-card-open
                                >
                                    <a
                                        :href="`${row.service_url}/activity/queue`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        ><ExternalLink
                                            class="size-3.5"
                                        />Open</a
                                    >
                                </Button>
                                <QueueRowMenu
                                    v-if="isAdmin"
                                    variant="card"
                                    :card-key="`${row.service}-${row.id}`"
                                    :title="row.title"
                                    :can-manual-import="!!row.download_id"
                                    :busy="isRemoving(row)"
                                    @grab="forceGrab(row)"
                                    @manual-import="openManualImport(row)"
                                    @remove="
                                        (verb) => removeQueueItem(row, verb)
                                    "
                                />
                            </div>
                        </div>
                    </template>
                </PhoneCardList>
            </template>

            <BulkActionBar
                v-if="bulkService !== null"
                :count="selectedQueueCount"
                :busy="queueBulkBusy"
                @clear="clearQueueSelection()"
            >
                <template #default="{ disabled }">
                    <Button
                        variant="outline"
                        size="sm"
                        class="h-7 text-xs"
                        :disabled="disabled"
                        data-bulk-queue-action="remove"
                        @click="queueBulkConfirm = 'remove'"
                    >
                        Remove…
                    </Button>
                    <Button
                        variant="destructive"
                        size="sm"
                        class="h-7 text-xs"
                        :disabled="disabled"
                        data-bulk-queue-action="blocklist"
                        @click="queueBulkConfirm = 'blocklist'"
                    >
                        Blocklist & retry…
                    </Button>
                </template>
                <template #primary="{ disabled }">
                    <Button
                        variant="outline"
                        size="sm"
                        class="h-10 px-4 text-xs"
                        :disabled="disabled"
                        data-bulk-queue-phone="remove"
                        @click="queueBulkConfirm = 'remove'"
                    >
                        Remove…
                    </Button>
                </template>
                <template #menu="{ disabled }">
                    <DropdownMenuItem
                        :disabled="queueBulkBusy"
                        data-bulk-select-all-phone
                        @select="setAllQueue(queuePageIds, true)"
                    >
                        Select all on this page
                    </DropdownMenuItem>
                    <DropdownMenuItem
                        :disabled="disabled"
                        class="text-destructive focus:text-destructive"
                        data-bulk-menu-item="blocklist"
                        @select="queueBulkConfirm = 'blocklist'"
                    >
                        Blocklist &amp; retry…
                    </DropdownMenuItem>
                </template>
            </BulkActionBar>

            <Dialog
                :open="queueBulkConfirm !== null"
                @update:open="
                    (open) => {
                        if (!open) queueBulkConfirm = null;
                    }
                "
            >
                <DialogContent
                    @close-auto-focus="
                        (event) =>
                            returnFocusToBulkMenu(
                                event,
                                '[data-bulk-queue-action=blocklist]',
                            )
                    "
                >
                    <DialogHeader>
                        <DialogTitle>
                            {{
                                queueBulkConfirm === 'blocklist'
                                    ? `Remove and blocklist ${selectedQueueCount} ${selectedQueueCount === 1 ? 'release' : 'releases'}?`
                                    : `Remove ${selectedQueueCount} ${selectedQueueCount === 1 ? 'item' : 'items'} from the grab queue?`
                            }}
                        </DialogTitle>
                        <DialogDescription>
                            {{
                                queueBulkConfirm === 'blocklist'
                                    ? 'Each release is blocklisted and a fresh search runs for it.'
                                    : 'Each item is removed from the grab queue and the download client.'
                            }}
                        </DialogDescription>
                    </DialogHeader>
                    <DialogFooter>
                        <Button
                            variant="outline"
                            @click="queueBulkConfirm = null"
                            >Cancel</Button
                        >
                        <Button
                            variant="destructive"
                            :disabled="queueBulkBusy"
                            data-bulk-queue-confirm
                            @click="runQueueBulk"
                            >Confirm</Button
                        >
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </template>

        <!-- History tab -->
        <template v-if="activeTab === 'history'">
            <div
                class="inline-flex h-7 w-fit items-center rounded-md border border-border bg-card p-0.5 touch:h-auto"
                role="tablist"
                aria-label="History service"
            >
                <button
                    v-for="service in ['sonarr', 'radarr'] as const"
                    :key="service"
                    type="button"
                    :data-history-service-tab="service"
                    :class="[
                        'inline-flex h-6 items-center rounded-[4px] px-2.5 text-[11.5px] font-medium transition-colors touch:h-10 touch:px-3',
                        historyFilters.service === service
                            ? 'bg-accent text-accent-foreground'
                            : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                    ]"
                    @click="showHistory(service)"
                >
                    {{ service === 'sonarr' ? 'Sonarr' : 'Radarr' }}
                </button>
            </div>

            <div v-if="!history" class="space-y-2">
                <Skeleton v-for="n in 8" :key="n" class="h-12 w-full" />
            </div>

            <div
                v-else-if="history.error"
                class="rounded-md border border-destructive/30 bg-destructive/10 px-3 py-2 text-[12px] text-destructive"
                data-history-error
            >
                {{ history.error }}
            </div>

            <div
                v-else-if="!history.configured || history.rows.length === 0"
                class="rounded-xl border border-border bg-card px-4 py-10 text-center text-sm text-muted-foreground"
                data-history-empty
            >
                <template v-if="!history.configured">
                    No active
                    {{ history.service === 'sonarr' ? 'Sonarr' : 'Radarr' }}
                    connection configured.
                </template>
                <template v-else-if="history.total > 0">
                    No history on this page.
                </template>
                <template v-else> No history yet. </template>
            </div>

            <div
                v-else
                class="overflow-x-auto rounded-xl border border-border bg-card"
            >
                <table class="w-full border-collapse text-[13px]">
                    <thead>
                        <tr>
                            <th
                                v-for="header in [
                                    'Event',
                                    'Title',
                                    'Quality',
                                    'When',
                                    ...(isAdmin ? [''] : []),
                                ]"
                                :key="header"
                                class="border-b border-border bg-card px-3 py-2 text-left text-[11.5px] font-medium tracking-[0.05em] text-muted-foreground uppercase"
                            >
                                {{ header }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="row in history.rows"
                            :key="`${row.service}-${row.id}`"
                            :data-history-row="`${row.service}-${row.id}`"
                            class="border-b border-border last:border-b-0 hover:bg-bg-hover"
                        >
                            <td class="px-3 py-2.5">
                                <Pill :variant="eventVariant(row.event_type)">
                                    {{ eventLabel(row.event_type) }}
                                </Pill>
                            </td>
                            <td class="px-3 py-2.5">
                                <div class="font-medium" data-history-title>
                                    {{ row.title ?? '—' }}
                                </div>
                                <div
                                    v-if="row.subtitle"
                                    class="text-[11.5px] text-muted-foreground"
                                >
                                    {{ row.subtitle }}
                                </div>
                                <div
                                    v-if="row.source_title"
                                    class="font-mono-tabular mt-1 text-[11px] break-all text-fg-subtle"
                                >
                                    {{ row.source_title }}
                                </div>
                            </td>
                            <td class="px-3 py-2.5 text-[12px]">
                                {{ row.quality ?? '—' }}
                            </td>
                            <td
                                class="font-mono-tabular px-3 py-2.5 text-[12px] text-muted-foreground"
                            >
                                {{ formatDate(row.date) }}
                            </td>
                            <td v-if="isAdmin" class="px-3 py-2.5 text-right">
                                <Button
                                    v-if="row.event_type === 'grabbed'"
                                    variant="ghost"
                                    size="sm"
                                    class="h-7 px-2 text-xs text-destructive hover:text-destructive"
                                    :disabled="markingFailed !== null"
                                    data-history-mark-failed
                                    @click="markFailed(row)"
                                >
                                    <Loader2
                                        v-if="markingFailed === row.id"
                                        class="mr-1 size-3.5 animate-spin"
                                    />Mark failed
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="
                    history &&
                    history.configured &&
                    !history.error &&
                    (historyLastPage > 1 || history.page > historyLastPage)
                "
                class="flex items-center justify-between gap-2"
            >
                <p class="text-[12px] text-muted-foreground" data-history-page>
                    Page {{ history.page }} of {{ historyLastPage }} ·
                    {{ history.total }} entries
                </p>
                <div class="flex gap-1">
                    <Button
                        variant="outline"
                        size="sm"
                        class="h-7 text-xs"
                        :disabled="history.page <= 1"
                        data-history-prev
                        @click="
                            showHistory(
                                history.service,
                                Math.min(history.page - 1, historyLastPage),
                            )
                        "
                    >
                        Previous
                    </Button>
                    <Button
                        variant="outline"
                        size="sm"
                        class="h-7 text-xs"
                        :disabled="history.page >= historyLastPage"
                        data-history-next
                        @click="showHistory(history.service, history.page + 1)"
                    >
                        Next
                    </Button>
                </div>
            </div>
        </template>

        <!-- Manual import dialog -->
        <Dialog
            :open="importingRow !== null"
            @update:open="(v) => !v && closeManualImport()"
        >
            <DialogContent v-if="importingRow" class="sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>
                        Manual import — {{ importingRow.title ?? 'queue item' }}
                    </DialogTitle>
                </DialogHeader>
                <div
                    v-if="importLoading"
                    class="flex items-center gap-2 py-6 text-sm text-muted-foreground"
                >
                    <Loader2 class="size-4 animate-spin" />
                    Discovering candidates…
                </div>
                <div
                    v-else-if="importError"
                    data-manual-import-error
                    class="rounded-md border border-destructive/30 bg-destructive/10 px-3 py-2 text-[12px] text-destructive"
                >
                    {{ importError }}
                </div>
                <div
                    v-else-if="importCandidates.length === 0"
                    class="rounded-md border border-border bg-bg-elev px-3 py-3 text-sm text-muted-foreground"
                >
                    No candidate files were returned. Sonarr/Radarr may not see
                    anything to import for this download yet.
                </div>
                <div v-else class="max-h-[55vh] space-y-2 overflow-y-auto">
                    <div
                        v-for="(candidate, idx) in importCandidates"
                        :key="idx"
                        data-manual-import-candidate
                        :data-manual-import-path="candidate.path"
                        :class="[
                            'flex items-start gap-3 rounded-md border border-border bg-card p-3',
                            !(
                                candidate.path &&
                                importSelected.has(candidate.path)
                            ) && 'opacity-60',
                        ]"
                    >
                        <Checkbox
                            data-manual-import-toggle
                            class="mt-0.5"
                            :model-value="
                                !!candidate.path &&
                                importSelected.has(candidate.path)
                            "
                            :disabled="
                                !candidate.path ||
                                !candidate.mapped ||
                                candidate.sample ||
                                importSubmitting
                            "
                            :aria-label="`Import ${candidateLabel(candidate)}`"
                            @update:model-value="
                                (value) =>
                                    candidate.path &&
                                    toggleImportCandidate(
                                        candidate.path,
                                        value === true,
                                    )
                            "
                        />
                        <div class="min-w-0 flex-1">
                            <div class="text-[13px] font-medium">
                                {{ candidateLabel(candidate) }}
                            </div>
                            <div
                                class="mt-1 flex flex-wrap items-center gap-2 text-[11.5px] text-muted-foreground"
                            >
                                <Pill
                                    v-if="candidate.sample"
                                    data-manual-import-sample
                                    variant="warn"
                                >
                                    Sample
                                </Pill>
                                <Pill
                                    v-if="!candidate.mapped"
                                    data-manual-import-unmapped
                                    variant="warn"
                                >
                                    Unmapped
                                </Pill>
                                <Pill v-if="candidate.quality" variant="info">
                                    {{ candidate.quality }}
                                </Pill>
                                <span v-if="candidate.release_group">{{
                                    candidate.release_group
                                }}</span>
                                <span v-if="candidate.languages.length > 0">
                                    {{ candidate.languages.join(', ') }}
                                </span>
                                <span v-if="candidate.size">{{
                                    formatBytes(candidate.size)
                                }}</span>
                            </div>
                            <div
                                v-if="candidate.rejections.length > 0"
                                class="border-warn/30 bg-warn/5 text-warn mt-2 space-y-1 rounded border p-2 text-[11.5px]"
                            >
                                <div
                                    v-for="(
                                        rejection, ri
                                    ) in candidate.rejections"
                                    :key="ri"
                                    class="flex items-start gap-1.5"
                                >
                                    <AlertTriangle class="mt-0.5 size-3" />
                                    <span>{{ rejection.reason }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <DialogFooter>
                    <Button
                        variant="ghost"
                        :disabled="importSubmitting"
                        @click="closeManualImport"
                    >
                        Cancel
                    </Button>
                    <Button
                        data-manual-import-submit
                        :disabled="
                            importSubmitting ||
                            importLoading ||
                            importSelected.size === 0
                        "
                        @click="submitManualImport"
                    >
                        <Loader2
                            v-if="importSubmitting"
                            class="mr-1.5 size-3.5 animate-spin"
                        />Import {{ importSelected.size }} of
                        {{ importCandidates.length }} file(s)
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
