<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Calendar, ChevronDown, Cpu, Download, Sparkles } from '@lucide/vue';
import { computed, onMounted, ref, watch } from 'vue';
import ActivityLogController from '@/actions/App/Http/Controllers/ActivityLogController';
import {
    InitialsAvatar,
    PageHeader,
    Pill,
    SvcChip,
    TimeStamp,
} from '@/components/mm';
import { Button } from '@/components/ui/button';
import { DropdownMenuItem } from '@/components/ui/dropdown-menu';
import { useCan } from '@/composables/useCan';
import { useRealtimeList } from '@/composables/useRealtimeList';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes';
import type { ActivityLogCategory, ActivityLogResource } from '@/typefinder';

interface PaginatorLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatorMeta {
    current_page: number;
    last_page: number;
    total: number;
    per_page: number;
}

interface ServiceOption {
    id: number;
    name: string;
    type: string;
}

const props = defineProps<{
    logs: {
        data: ActivityLogResource[];
        links: PaginatorLink[];
        meta: PaginatorMeta;
    };
    filters: {
        action: string;
        service_id: number | null;
        since: number | 'today';
        category: ActivityLogCategory | null;
    };
    filterOptions: {
        actions: string[];
        services: ServiceOption[];
        rangeHours: number[];
        todayValue: 'today';
        categories: ActivityLogCategory[];
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Live', href: dashboard().url },
            { title: 'Activity log', href: ActivityLogController.index.url() },
        ],
    },
});

const { isAdmin } = useCan();

type AuditChange = { from?: unknown; to?: unknown; changed?: boolean };

const hasFilter = computed(
    () =>
        props.filters.action !== '' ||
        props.filters.service_id !== null ||
        props.filters.category !== null,
);
const onFirstPage = computed(() => props.logs.meta.current_page === 1);
const merge = computed(() => !hasFilter.value && onFirstPage.value);

const {
    items: liveLogs,
    staleCount,
    missedReconnect,
    pause,
    resume,
    reseed,
    subscribe,
} = useRealtimeList<ActivityLogResource, 'ActivityLogCreated'>({
    channel: 'activity',
    event: 'ActivityLogCreated',
    keyField: 'id',
    initial: props.logs.data,
    cap: props.logs.meta.per_page,
    // A restored connection runs the "N new" refresh (hoisted, below).
    refresh: (done) => refresh(done),
});

// Audit rows arrive on their own admin-only channel. They are never merged
// live (they would bypass the category filter); they only bump the
// "N new" counter that offers a refresh.
const auditFeed = useRealtimeList<ActivityLogResource, 'ActivityLogCreated'>({
    channel: 'activity.audit',
    event: 'ActivityLogCreated',
    keyField: 'id',
});
auditFeed.pause();

const newCount = computed(() => {
    if (props.filters.category === 'audit') {
        return auditFeed.staleCount.value;
    }

    if (props.filters.category === 'activity') {
        return staleCount.value;
    }

    return staleCount.value + auditFeed.staleCount.value;
});

watch(
    merge,
    (canMerge) => {
        if (canMerge) {
            resume();
        } else {
            pause();
        }
    },
    { immediate: true },
);

// preserveState navigations and reloads replace the prop without a remount;
// reseed the live list from every fresh payload so it never renders rows
// from a previous filter/page.
watch(
    () => props.logs.data,
    (rows) => reseed(rows),
);

onMounted(() => {
    subscribe();

    if (isAdmin.value) {
        auditFeed.subscribe();
    }
});

const visibleLogs = computed(() =>
    merge.value ? liveLogs.value : props.logs.data,
);

function refresh(done?: () => void): void {
    // The prop watcher reseeds; pause state stays governed by the merge
    // watcher so a refresh in a filtered view does not un-pause the list.
    // An unchanged answer keeps the old prop (Inertia preserves equal
    // props), so the watcher never reseeds: reseed here too, which clears
    // the "N new" and reconnect notices either way.
    router.reload({
        only: ['logs'],
        onSuccess: () => reseed(props.logs.data),
        onFinish: done,
    });
    auditFeed.resume();
    auditFeed.pause();
}

function applyFilters(next: {
    action?: string;
    service_id?: number | null;
    since?: number | 'today';
    category?: ActivityLogCategory | null;
}) {
    // ?? would treat an explicit null (intent: clear the filter) as
    // "fall through to the current value", so distinguish "key present"
    // from "key absent" with `in`.
    const merged = {
        action: 'action' in next ? (next.action ?? '') : props.filters.action,
        service_id:
            'service_id' in next ? next.service_id : props.filters.service_id,
        since: 'since' in next ? (next.since ?? 24) : props.filters.since,
        category: 'category' in next ? next.category : props.filters.category,
    };

    const query: Record<string, string | number> = {};

    if (merged.action) {
        query.action = merged.action;
    }

    if (merged.service_id) {
        query.service_id = merged.service_id;
    }

    if (merged.since && merged.since !== 24) {
        query.since = merged.since;
    }

    if (merged.category) {
        query.category = merged.category;
    }

    // The fresh payload covers any audit rows that arrived meanwhile, so
    // their "N new" count must not outlive the filter change.
    auditFeed.resume();
    auditFeed.pause();

    router.get(ActivityLogController.index.url(), query, {
        preserveScroll: true,
        replace: true,
    });
}

function setCategory(value: 'all' | 'activity' | 'audit'): void {
    applyFilters({ category: value === 'all' ? null : value });
}

function setRange(value: number | 'today'): void {
    applyFilters({ since: value });
}

function rangeButtonLabel(value: number | 'today'): string {
    if (value === 'today') {
        return 'Today';
    }

    if (value <= 24) {
        return `${value}h`;
    }

    return `${Math.round(value / 24)}d`;
}

function svcId(name: string | null | undefined): string {
    if (!name) {
        return 'system';
    }

    const t = name.toLowerCase();

    if (t.includes('jellyseerr') || t.includes('seerr')) {
        return 'seerr';
    }

    if (t.includes('sonarr')) {
        return 'sonarr';
    }

    if (t.includes('radarr')) {
        return 'radarr';
    }

    if (t.includes('emby')) {
        return 'emby';
    }

    if (t.includes('prowlarr')) {
        return 'prowlarr';
    }

    return 'system';
}

function statusVariant(
    action: string,
): 'ok' | 'warn' | 'danger' | 'info' | 'default' {
    if (/delete|remove|fail/.test(action)) {
        return 'danger';
    }

    if (/timeout|degrad|warn/.test(action)) {
        return 'warn';
    }

    if (/import|grab|approve|complete|added/.test(action)) {
        return 'ok';
    }

    return 'info';
}

function channelLabel(action: string): string {
    if (/webhook|received/.test(action)) {
        return 'webhook';
    }

    if (/ai|tool/.test(action)) {
        return 'ai';
    }

    if (/monitor|health/.test(action)) {
        return 'monitor';
    }

    return 'web';
}

const SERVICE_LABELS: Record<string, string> = {
    sonarr: 'Sonarr',
    radarr: 'Radarr',
    seerr: 'Seerr',
    prowlarr: 'Prowlarr',
    sabnzbd: 'SABnzbd',
    emby: 'Emby',
};

// Map raw action strings (e.g. `webhook.sabnzbd.download.completed`,
// `action_request.created`, `sabnzbd.slot.deleted`) into a human label
// for the activity log row. Falls back to the original action if the
// shape is unfamiliar so we never lose information silently.
function humanizeAction(action: string): string {
    if (!action) {
        return '—';
    }

    const parts = action.split('.');

    // webhook.{service}.{event...} — keep the service chip first.
    if (parts.length >= 3 && parts[0] === 'webhook') {
        const service = SERVICE_LABELS[parts[1]] ?? capitalize(parts[1]);
        const event = parts.slice(2).join('_');

        return `${service} · ${capitalize(event.replace(/_/g, ' '))}`;
    }

    // `sabnzbd.queue.paused`, `sabnzbd.slot.deleted`, `sabnzbd.download.completed`
    if (parts.length >= 2 && SERVICE_LABELS[parts[0]]) {
        const service = SERVICE_LABELS[parts[0]];
        const rest = parts.slice(1).join(' ').replace(/_/g, ' ');

        return `${service} · ${capitalize(rest)}`;
    }

    // `action_request.created` — generic "category · verb" shape.
    if (parts.length === 2) {
        const category = capitalize(parts[0].replace(/_/g, ' '));
        const verb = capitalize(parts[1].replace(/_/g, ' '));

        return `${category} · ${verb}`;
    }

    return capitalize(action.replace(/[._]/g, ' '));
}

function capitalize(value: string): string {
    if (!value) {
        return '';
    }

    return value.charAt(0).toUpperCase() + value.slice(1);
}

function goToPage(url: string | null) {
    if (!url) {
        return;
    }

    router.get(url, {}, { preserveState: true, preserveScroll: true });
}

const actorOptions = computed<string[]>(() => {
    const set = new Set<string>(['all']);

    for (const log of visibleLogs.value) {
        set.add(log.user_name ?? 'system');
    }

    return [...set];
});

function setActor(name: string): void {
    // Backend filter is by service/action only; actor filter is client-side.
    actorFilter.value = name;
}

const actorFilter = ref<string>('all');

const filteredLogs = computed(() =>
    actorFilter.value === 'all'
        ? visibleLogs.value
        : visibleLogs.value.filter(
              (log) => (log.user_name ?? 'system') === actorFilter.value,
          ),
);

function setService(id: 'all' | number): void {
    if (id === 'all') {
        applyFilters({ service_id: null });

        return;
    }

    applyFilters({ service_id: id });
}

function exportUrl(): string {
    const params = new URLSearchParams();

    if (props.filters.action) {
        params.set('action', props.filters.action);
    }

    if (props.filters.service_id) {
        params.set('service_id', String(props.filters.service_id));
    }

    if (props.filters.since !== 24) {
        params.set('since', String(props.filters.since));
    }

    if (props.filters.category) {
        params.set('category', props.filters.category);
    }

    const qs = params.toString();
    const base = ActivityLogController.exportMethod.url();

    return qs ? `${base}?${qs}` : base;
}

const expanded = ref<Set<number>>(new Set());

function toggleExpanded(id: number): void {
    const next = new Set(expanded.value);

    if (next.has(id)) {
        next.delete(id);
    } else {
        next.add(id);
    }

    expanded.value = next;
}

function auditChanges(
    log: ActivityLogResource,
): Array<{ field: string; change: AuditChange }> {
    const changes = (log.metadata?.changes ?? {}) as Record<
        string,
        AuditChange
    >;

    return Object.entries(changes).map(([field, change]) => ({
        field,
        change,
    }));
}

function formatAuditValue(value: unknown): string {
    if (value === null || value === undefined || value === '') {
        return '—';
    }

    return typeof value === 'string' ? value : JSON.stringify(value);
}
</script>

<template>
    <Head title="Activity log" />

    <div class="flex flex-col gap-4 p-5">
        <!-- Hero -->
        <PageHeader>
            <template #title>
                <h1 class="text-[22px] font-semibold tracking-tight">
                    Activity log
                </h1>
            </template>
            <template #description>
                <p class="mt-1 max-w-[640px] text-[13px] text-muted-foreground">
                    Every webhook, tool call and write — same source as the
                    dashboard. Admins also see the Audit category: who changed
                    users, connections, removals and settings.
                </p>
            </template>
            <template #filters>
                <div
                    class="scrollbar-none inline-flex h-7 max-w-full items-center overflow-x-auto overflow-y-hidden rounded-md border border-border bg-card p-0.5 touch:h-auto"
                    data-filter-strip
                >
                    <Calendar
                        class="ml-1.5 size-3.5 shrink-0 text-muted-foreground"
                    />
                    <button
                        v-for="value in [
                            filterOptions.todayValue,
                            ...filterOptions.rangeHours,
                        ]"
                        :key="value"
                        type="button"
                        :class="
                            cn(
                                'inline-flex h-6 shrink-0 items-center rounded-[4px] px-2 text-[11.5px] font-medium transition-colors outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset touch:h-10 touch:min-w-10 touch:justify-center',
                                filters.since === value
                                    ? 'bg-accent text-accent-foreground'
                                    : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                            )
                        "
                        @click="setRange(value)"
                    >
                        {{ rangeButtonLabel(value) }}
                    </button>
                </div>
            </template>
            <template #secondaryActions>
                <a
                    :href="exportUrl()"
                    class="inline-flex h-7 items-center gap-1.5 rounded-md border border-border bg-card px-2 text-xs font-medium text-foreground transition-colors hover:bg-bg-hover"
                    title="Newline-delimited JSON — one log row per line, suitable for jq or log shippers"
                >
                    <Download class="size-3.5" />Export NDJSON
                </a>
            </template>
            <template #menu>
                <DropdownMenuItem as-child data-page-header-item="export">
                    <a :href="exportUrl()">
                        <Download class="size-3.5" />Export NDJSON
                    </a>
                </DropdownMenuItem>
            </template>
        </PageHeader>

        <!-- Filters -->
        <div
            class="flex flex-wrap items-center gap-3 rounded-xl border border-border bg-card p-3"
            data-activity-log-filters
        >
            <span
                class="text-[11.5px] font-semibold tracking-[0.05em] text-muted-foreground uppercase"
                >Filter</span
            >
            <div class="flex flex-wrap items-center gap-1">
                <span class="text-xs text-muted-foreground">Actor</span>
                <button
                    v-for="actor in actorOptions"
                    :key="actor"
                    type="button"
                    :class="
                        cn(
                            'inline-flex h-6 items-center rounded-md px-2 text-[11.5px] font-medium transition-colors touch:h-10 touch:min-w-10 touch:justify-center',
                            actorFilter === actor
                                ? 'bg-accent text-accent-foreground'
                                : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                        )
                    "
                    @click="setActor(actor)"
                >
                    {{ actor }}
                </button>
            </div>
            <span class="h-4 w-px bg-border" />
            <div class="flex flex-wrap items-center gap-1">
                <span class="text-xs text-muted-foreground">Service</span>
                <button
                    type="button"
                    :class="
                        cn(
                            'inline-flex h-6 items-center rounded-md px-2 text-[11.5px] font-medium transition-colors touch:h-10 touch:min-w-10 touch:justify-center',
                            filters.service_id === null
                                ? 'bg-accent text-accent-foreground'
                                : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                        )
                    "
                    @click="setService('all')"
                >
                    all
                </button>
                <button
                    v-for="service in filterOptions.services"
                    :key="service.id"
                    type="button"
                    :class="
                        cn(
                            'inline-flex h-6 items-center rounded-md px-2 text-[11.5px] font-medium transition-colors touch:h-10 touch:min-w-10 touch:justify-center',
                            filters.service_id === service.id
                                ? 'bg-accent text-accent-foreground'
                                : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                        )
                    "
                    @click="setService(service.id)"
                >
                    {{ service.type }}
                </button>
            </div>
            <template v-if="filterOptions.categories.length > 0">
                <span class="h-4 w-px bg-border" />
                <div
                    class="flex flex-wrap items-center gap-1"
                    data-category-filter
                >
                    <span class="text-xs text-muted-foreground">Category</span>
                    <button
                        v-for="value in [
                            'all',
                            ...filterOptions.categories,
                        ] as const"
                        :key="value"
                        type="button"
                        :data-category-option="value"
                        :class="
                            cn(
                                'inline-flex h-6 items-center rounded-md px-2 text-[11.5px] font-medium capitalize transition-colors touch:h-10 touch:min-w-10 touch:justify-center',
                                (filters.category ?? 'all') === value
                                    ? 'bg-accent text-accent-foreground'
                                    : 'text-muted-foreground hover:bg-bg-hover hover:text-foreground',
                            )
                        "
                        @click="setCategory(value)"
                    >
                        {{ value }}
                    </button>
                </div>
            </template>
            <div
                class="ml-auto flex flex-wrap items-center justify-end gap-x-2 gap-y-1"
            >
                <span
                    v-if="newCount > 0"
                    class="flex items-center gap-1.5 text-xs text-accent"
                    data-activity-new-count
                >
                    <Sparkles class="size-3.5" />
                    {{ newCount }} new
                </span>
                <span
                    v-if="missedReconnect"
                    class="flex items-center gap-1.5 text-xs text-accent"
                    data-activity-reconnect
                >
                    <Sparkles class="size-3.5" />
                    Connection restored — new entries may have arrived.
                </span>
                <Button
                    v-if="newCount > 0 || missedReconnect"
                    variant="ghost"
                    size="sm"
                    class="h-6 px-2 text-xs"
                    data-activity-refresh
                    @click="refresh()"
                >
                    Refresh
                </Button>
                <span
                    class="font-mono-tabular text-[11.5px] text-muted-foreground"
                >
                    {{ filteredLogs.length }} of {{ logs.meta.total }}
                </span>
            </div>
        </div>

        <!-- Log timeline -->
        <div
            class="overflow-hidden rounded-xl border border-border bg-card"
            data-activity-feed
        >
            <div
                v-for="(log, i) in filteredLogs"
                :key="log.id"
                :data-activity-row="log.id"
                :data-audit-row="log.category === 'audit' ? log.id : undefined"
                :class="
                    i < filteredLogs.length - 1 ? 'border-b border-border' : ''
                "
            >
                <div
                    class="flex items-center gap-3 px-4 py-2.5 text-[13px] max-lg:flex-wrap max-lg:gap-x-2 max-lg:gap-y-1"
                >
                    <TimeStamp
                        :iso="log.created_at"
                        mode="datetime"
                        class="font-mono-tabular w-36 shrink-0 text-[11.5px] text-fg-subtle max-lg:w-auto"
                    />
                    <span
                        v-if="!log.user_name"
                        class="inline-flex h-5 items-center gap-1 rounded-full border border-border bg-bg-elev px-2 text-[11px] text-muted-foreground"
                    >
                        <Cpu class="size-3" />system
                    </span>
                    <span
                        v-else
                        class="flex w-32 items-center gap-2 truncate max-lg:w-auto"
                    >
                        <InitialsAvatar :name="log.user_name" :size="20" />
                        <span class="truncate text-[12.5px]">{{
                            log.user_name
                        }}</span>
                    </span>
                    <SvcChip
                        v-if="log.service_name"
                        :id="svcId(log.service_name)"
                        :label="log.service_name"
                        class="max-lg:min-w-0 max-lg:wrap-anywhere"
                    />
                    <span v-else class="text-[12px] text-fg-subtle">—</span>
                    <span
                        class="min-w-[160px] text-[12px] text-foreground max-lg:min-w-0"
                        :title="log.action"
                    >
                        {{ humanizeAction(log.action) }}
                    </span>
                    <span
                        class="min-w-0 flex-1 truncate text-[12.5px] text-muted-foreground max-lg:order-last max-lg:basis-full max-lg:wrap-anywhere max-lg:whitespace-normal"
                        data-activity-description
                    >
                        {{ log.description }}
                    </span>
                    <Pill
                        v-if="log.category === 'audit'"
                        variant="warn"
                        class="text-[10.5px]"
                        >audit</Pill
                    >
                    <Pill v-else class="text-[10.5px]">{{
                        channelLabel(log.action)
                    }}</Pill>
                    <Pill :variant="statusVariant(log.action)" dot>ok</Pill>
                    <Button
                        v-if="
                            log.category === 'audit' &&
                            auditChanges(log).length > 0
                        "
                        variant="ghost"
                        size="sm"
                        class="size-6 p-0"
                        :aria-label="
                            expanded.has(log.id)
                                ? 'Hide changes'
                                : 'Show changes'
                        "
                        data-audit-expand
                        @click="toggleExpanded(log.id)"
                    >
                        <ChevronDown
                            class="size-3.5 transition-transform"
                            :class="{ 'rotate-180': expanded.has(log.id) }"
                        />
                    </Button>
                </div>
                <div
                    v-if="expanded.has(log.id)"
                    class="border-t border-border bg-bg-elev px-4 py-2.5"
                    data-audit-changes
                >
                    <table class="w-full text-[12px]">
                        <thead>
                            <tr
                                class="text-left text-[11px] tracking-[0.05em] text-muted-foreground uppercase"
                            >
                                <th class="py-1 pr-3 font-medium">Field</th>
                                <th class="py-1 pr-3 font-medium">From</th>
                                <th class="py-1 font-medium">To</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="entry in auditChanges(log)"
                                :key="entry.field"
                                :data-audit-change="entry.field"
                            >
                                <td
                                    class="font-mono-tabular py-1 pr-3 text-muted-foreground"
                                >
                                    {{ entry.field }}
                                </td>
                                <td
                                    v-if="entry.change.changed === true"
                                    colspan="2"
                                    class="py-1 text-fg-subtle italic"
                                >
                                    changed (value not recorded)
                                </td>
                                <template v-else>
                                    <td
                                        class="font-mono-tabular py-1 pr-3 break-all"
                                    >
                                        {{
                                            formatAuditValue(entry.change.from)
                                        }}
                                    </td>
                                    <td
                                        class="font-mono-tabular py-1 break-all"
                                    >
                                        {{ formatAuditValue(entry.change.to) }}
                                    </td>
                                </template>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div
                v-if="filteredLogs.length === 0"
                class="px-4 py-12 text-center text-sm text-fg-subtle"
            >
                No activity matches these filters.
            </div>
        </div>

        <!-- Pagination -->
        <div
            v-if="logs.meta.last_page > 1"
            class="flex flex-wrap items-center justify-between gap-2"
        >
            <p class="text-sm text-muted-foreground">
                Page {{ logs.meta.current_page }} of {{ logs.meta.last_page }} —
                <span class="font-mono-tabular">{{ logs.meta.total }}</span>
                entries
            </p>
            <div class="flex flex-wrap gap-1 touch:gap-3">
                <Button
                    v-for="link in logs.links"
                    :key="link.label"
                    :variant="link.active ? 'default' : 'outline'"
                    size="sm"
                    :disabled="!link.url"
                    @click="goToPage(link.url)"
                >
                    <span v-html="link.label" />
                </Button>
            </div>
        </div>
    </div>
</template>
