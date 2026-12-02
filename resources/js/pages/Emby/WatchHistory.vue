<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { Download, ExternalLink, Sparkles } from '@lucide/vue';
import { computed, onMounted, ref, watch } from 'vue';
import WatchHistoryController from '@/actions/App/Http/Controllers/Emby/WatchHistoryController';
import {
    InitialsAvatar,
    OpenInServiceButton,
    PageHeader,
    PhoneCardList,
    Pill,
    StatCard,
    SvcChip,
    TimeStamp,
    TimeWindowFilter,
} from '@/components/mm';
import { Button } from '@/components/ui/button';
import { DropdownMenuItem } from '@/components/ui/dropdown-menu';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useCan } from '@/composables/useCan';
import { useRealtimeList } from '@/composables/useRealtimeList';
import { dashboard } from '@/routes';
import type { EmbyActivityResource } from '@/typefinder';

type Activity = EmbyActivityResource;

/** An EmbyPlaybackUpdated payload: the row, minus the per-reader permission, plus its link's owner. */
type PlaybackPayload = Omit<Activity, 'can_toggle_played'> & {
    user_id: number | null;
};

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

interface Totals {
    total_ticks: number;
    sessions: number;
    completed_sessions: number;
    top_user: { name: string; ticks: number; sessions: number } | null;
}

const props = defineProps<{
    connection: { url: string } | null;
    activities: {
        data: Activity[];
        links: PaginatorLink[];
        meta: PaginatorMeta;
    };
    totals: Totals;
    filters: { media_type: string; since: string };
    filterOptions: { windows: Array<{ value: string; label: string }> };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Live', href: dashboard().url },
            {
                title: 'Watch history',
                href: WatchHistoryController.index.url(),
            },
        ],
    },
});

const page = usePage();
const { can } = useCan();
const isViewer = computed(() => !can('manage-library'));

const hasFilter = computed(() => props.filters.media_type !== '');
const onFirstPage = computed(() => props.activities.meta.current_page === 1);
const merge = computed(
    () => !hasFilter.value && onFirstPage.value && !isViewer.value,
);

/**
 * A row's progress changes while it plays, so a broadcast (or one kept
 * through a reconnect reload and re-applied onto the reseed) replaces the
 * listed row only when it is at least as new. Without a time to compare,
 * the incoming row wins, as it would with no rule.
 */
function isAtLeastAsNew(current: Activity, incoming: Activity): boolean {
    if (current.updated_at === null || incoming.updated_at === null) {
        return true;
    }

    return Date.parse(incoming.updated_at) >= Date.parse(current.updated_at);
}

/**
 * The broadcast goes to every reader, so it cannot say whether this reader
 * may toggle the played state. Apply EmbyActivity::playedStateEditableBy():
 * admins, or the owner of the row's Emby link. The server re-checks.
 */
function liveActivityRow(payload: PlaybackPayload): Activity {
    const { user_id: ownerId, ...row } = payload;

    return {
        ...row,
        can_toggle_played:
            can('admin') ||
            (ownerId !== null && ownerId === page.props.auth.user.id),
    };
}

const {
    items: liveActivities,
    staleCount,
    missedReconnect,
    pause,
    resume,
    reseed,
    subscribe,
} = useRealtimeList<Activity, PlaybackPayload>({
    channel: 'emby.activity',
    event: 'EmbyPlaybackUpdated',
    keyField: 'id',
    initial: props.activities.data,
    cap: props.activities.meta.per_page,
    map: liveActivityRow,
    replaces: isAtLeastAsNew,
    // A restored connection runs the "N new" refresh (hoisted, below).
    refresh: (done) => refresh(done),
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
    () => props.activities.data,
    (rows) => reseed(rows),
);

onMounted(subscribe);

const visibleActivities = computed(() =>
    merge.value ? liveActivities.value : props.activities.data,
);

function refresh(done?: () => void): void {
    // The prop watcher reseeds; pause state stays governed by the merge
    // watcher so a refresh in a filtered view does not un-pause the list.
    // An unchanged answer keeps the old prop (Inertia preserves equal
    // props), so the watcher never reseeds: reseed here too, which clears
    // the "N new" and reconnect notices either way.
    router.reload({
        only: ['activities'],
        onSuccess: () => reseed(props.activities.data),
        onFinish: done,
    });
}

const togglingPlayed = ref<number | null>(null);

// Emby's played flag isn't stored, so both actions are offered; the
// server decides who may use them (can_toggle_played) and re-checks.
function setPlayed(activity: Activity, played: boolean): void {
    if (togglingPlayed.value !== null) {
        return;
    }

    togglingPlayed.value = activity.id;
    router.post(
        WatchHistoryController.togglePlayed.url(activity.id),
        { played },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingPlayed.value = null;
            },
        },
    );
}

function ticksToHours(ticks: number | null): number {
    if (!ticks) {
        return 0;
    }

    return ticks / 10_000_000 / 3600;
}

function ticksToText(ticks: number | null): string {
    if (!ticks) {
        return '0m';
    }

    const total = Math.floor(ticks / 10_000_000);
    const h = Math.floor(total / 3600);
    const m = Math.floor((total % 3600) / 60);

    if (h > 0) {
        return `${h}h ${m}m`;
    }

    return `${m}m`;
}

function completionPct(activity: Activity): number {
    const pos = activity.play_position ?? 0;
    const dur = activity.duration_ticks ?? 0;

    if (!dur) {
        return 0;
    }

    return Math.min(100, (pos / dur) * 100);
}

const totalsView = computed(() => {
    const t = props.totals;

    return {
        hours: ticksToHours(t.total_ticks),
        sessions: t.sessions,
        completionRate:
            t.sessions > 0
                ? Math.round((t.completed_sessions / t.sessions) * 100)
                : 0,
        topUser: t.top_user,
    };
});

function applyFilters(next: { media_type?: string; since?: string }) {
    const merged = {
        media_type:
            'media_type' in next
                ? (next.media_type ?? '')
                : props.filters.media_type,
        since: 'since' in next ? (next.since ?? '7d') : props.filters.since,
    };

    const query: Record<string, string | number> = {};

    if (merged.media_type) {
        query.media_type = merged.media_type;
    }

    if (merged.since && merged.since !== '7d') {
        query.since = merged.since;
    }

    router.get(WatchHistoryController.index.url(), query, {
        preserveScroll: true,
        replace: true,
    });
}

function onMediaTypeChange(value: unknown) {
    const v = typeof value === 'string' ? value : '';
    applyFilters({ media_type: v === 'all' ? '' : v });
}

function setRange(value: string) {
    applyFilters({ since: value });
}

const exportUrl = computed(() => {
    const params = new URLSearchParams();

    if (props.filters.media_type) {
        params.set('media_type', props.filters.media_type);
    }

    if (props.filters.since !== '7d') {
        params.set('since', String(props.filters.since));
    }

    const qs = params.toString();
    const base = WatchHistoryController.exportMethod.url();

    return qs ? `${base}?${qs}` : base;
});

function goToPage(url: string | null) {
    if (!url) {
        return;
    }

    router.get(url, {}, { preserveState: true, preserveScroll: true });
}

function currentFilter(): string {
    return props.filters.media_type === '' ? 'all' : props.filters.media_type;
}
</script>

<template>
    <Head title="Watch history" />

    <div class="flex flex-col gap-4 p-5">
        <!-- Hero -->
        <PageHeader>
            <template #eyebrow>
                <div class="mb-1.5 flex items-center gap-2">
                    <SvcChip id="emby" />
                    <span class="text-fg-subtle">/</span>
                    <span class="text-[13px] text-muted-foreground"
                        >Watch history</span
                    >
                </div>
            </template>
            <template #title>
                <h1
                    class="text-[22px] leading-tight font-semibold tracking-tight"
                >
                    Watch history
                </h1>
            </template>
            <template #description>
                <p class="mt-1 text-[13px] text-muted-foreground">
                    {{ activities.meta.total }} entries · recorded from Emby
                    playback webhooks
                </p>
            </template>
            <template #filters>
                <Select
                    :default-value="currentFilter()"
                    @update:model-value="onMediaTypeChange"
                >
                    <SelectTrigger
                        data-watch-media-type
                        class="h-7 w-32 text-xs"
                    >
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All types</SelectItem>
                        <SelectItem value="movie">Movie</SelectItem>
                        <SelectItem value="episode">Episode</SelectItem>
                    </SelectContent>
                </Select>
                <TimeWindowFilter
                    :options="filterOptions.windows"
                    :model-value="filters.since"
                    @update:model-value="setRange"
                />
            </template>
            <template #secondaryActions>
                <a
                    :href="exportUrl"
                    class="inline-flex h-7 items-center gap-1.5 rounded-md border border-border bg-card px-2 text-xs font-medium text-foreground transition-colors hover:bg-bg-hover"
                >
                    <Download class="size-3.5" />Export CSV
                </a>
                <OpenInServiceButton
                    :href="props.connection?.url"
                    label="Open Emby"
                />
            </template>
            <template #menu>
                <DropdownMenuItem as-child data-page-header-item="export">
                    <a :href="exportUrl">
                        <Download class="size-3.5" />Export CSV
                    </a>
                </DropdownMenuItem>
                <DropdownMenuItem
                    v-if="props.connection?.url"
                    as-child
                    data-page-header-item="open-emby"
                >
                    <a
                        :href="props.connection.url"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <ExternalLink class="size-3.5" />Open Emby
                    </a>
                </DropdownMenuItem>
            </template>
        </PageHeader>

        <!-- Stats -->
        <div
            class="grid gap-4 max-sm:grid-cols-2 max-sm:gap-3 md:grid-cols-2 xl:grid-cols-4"
        >
            <StatCard
                label="Total watch time"
                :value="`${totalsView.hours.toFixed(1)}h`"
                :hint="`across ${totalsView.sessions} sessions`"
            />
            <StatCard
                label="Sessions"
                :value="totalsView.sessions"
                hint="in this range"
            />
            <StatCard
                label="Completion rate"
                :value="`${totalsView.completionRate}%`"
                hint="≥90% counted as complete"
            />
            <div
                class="flex min-h-[110px] flex-col gap-2.5 rounded-xl border border-border bg-card p-5 max-sm:min-h-0 max-sm:min-w-0 max-sm:p-3.5"
            >
                <span
                    class="text-[11.5px] font-semibold tracking-[0.05em] text-muted-foreground uppercase"
                    >Top user</span
                >
                <div
                    v-if="totalsView.topUser"
                    class="flex items-center gap-2.5"
                >
                    <InitialsAvatar
                        :name="totalsView.topUser.name"
                        :size="32"
                    />
                    <div class="max-sm:min-w-0">
                        <div
                            class="text-[15px] font-semibold max-sm:break-words"
                        >
                            {{ totalsView.topUser.name }}
                        </div>
                        <div
                            class="font-mono-tabular text-[11.5px] text-muted-foreground"
                        >
                            {{ ticksToText(totalsView.topUser.ticks) }} ·
                            {{ totalsView.topUser.sessions }} sessions
                        </div>
                    </div>
                </div>
                <div v-else class="text-sm text-fg-subtle">No data</div>
            </div>
        </div>

        <!-- Stale notice -->
        <div
            v-if="staleCount > 0 || missedReconnect"
            data-watch-stale
            class="flex items-center justify-between rounded-md border border-accent/40 bg-accent/10 px-3 py-2 text-sm"
        >
            <span class="flex items-center gap-2 text-accent">
                <Sparkles class="size-4 shrink-0" />
                <span>
                    <template v-if="staleCount > 0">
                        {{ staleCount }} new
                        {{ staleCount === 1 ? 'entry' : 'entries' }} arrived.
                    </template>
                    <template v-if="missedReconnect">
                        Connection restored — new entries may have arrived.
                    </template>
                </span>
            </span>
            <Button size="sm" variant="ghost" @click="refresh()"
                >Refresh</Button
            >
        </div>

        <!-- Table -->
        <div
            class="overflow-hidden rounded-xl border border-border bg-card"
            :class="{ 'max-sm:hidden': visibleActivities.length > 0 }"
        >
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-[13px]">
                    <thead class="max-sm:hidden">
                        <tr>
                            <th
                                v-for="h in [
                                    'Started',
                                    'User',
                                    'Title',
                                    'Watched',
                                    'Completion',
                                    'Type',
                                    '',
                                ]"
                                :key="h"
                                class="border-b border-border bg-card px-3 py-2 text-left text-[11.5px] font-medium tracking-[0.05em] text-muted-foreground uppercase"
                            >
                                {{ h }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="activity in visibleActivities"
                            :key="activity.id"
                            :data-watch-row="activity.id"
                            class="border-b border-border last:border-b-0 hover:bg-bg-hover"
                        >
                            <td
                                class="font-mono-tabular px-3 py-2.5 text-[11.5px] whitespace-nowrap text-fg-subtle"
                            >
                                <TimeStamp :iso="activity.created_at" />
                            </td>
                            <td class="px-3 py-2.5">
                                <span class="flex items-center gap-2">
                                    <InitialsAvatar
                                        :name="activity.emby_username ?? '?'"
                                        :size="20"
                                    />
                                    <span>{{
                                        activity.emby_username ?? '—'
                                    }}</span>
                                </span>
                            </td>
                            <td class="px-3 py-2.5">
                                <div class="font-medium">
                                    {{ activity.media_title ?? '—' }}
                                </div>
                                <div
                                    v-if="activity.series_title"
                                    class="text-[11.5px] text-muted-foreground"
                                >
                                    {{ activity.series_title }}
                                </div>
                            </td>
                            <td
                                class="font-mono-tabular px-3 py-2.5 text-[12px]"
                            >
                                {{ ticksToText(activity.play_position) }}
                            </td>
                            <td class="px-3 py-2.5">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="h-1 w-20 overflow-hidden rounded-full bg-bg-elev"
                                    >
                                        <div
                                            class="h-full rounded-full"
                                            :class="
                                                completionPct(activity) < 50
                                                    ? 'bg-warning'
                                                    : 'bg-accent'
                                            "
                                            :style="{
                                                width: `${completionPct(activity)}%`,
                                            }"
                                        />
                                    </div>
                                    <span
                                        class="font-mono-tabular w-10 text-[11.5px]"
                                        >{{
                                            Math.round(completionPct(activity))
                                        }}%</span
                                    >
                                </div>
                            </td>
                            <td class="px-3 py-2.5">
                                <Pill v-if="activity.media_type">{{
                                    activity.media_type
                                }}</Pill>
                                <span v-else class="text-fg-subtle">—</span>
                            </td>
                            <td class="px-3 py-2.5 text-right">
                                <div
                                    v-if="activity.can_toggle_played === true"
                                    class="flex justify-end gap-1"
                                >
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        class="h-7 px-2 text-xs"
                                        :disabled="
                                            togglingPlayed === activity.id
                                        "
                                        :data-mark-played="activity.id"
                                        @click="setPlayed(activity, true)"
                                    >
                                        Mark played
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        class="h-7 px-2 text-xs"
                                        :disabled="
                                            togglingPlayed === activity.id
                                        "
                                        :data-mark-unplayed="activity.id"
                                        @click="setPlayed(activity, false)"
                                    >
                                        Mark unplayed
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="visibleActivities.length === 0">
                            <td
                                colspan="7"
                                class="px-3 py-8 text-center text-sm text-fg-subtle"
                            >
                                No activity yet.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <PhoneCardList
            v-if="visibleActivities.length > 0"
            :items="visibleActivities"
            :item-key="(activity) => activity.id"
            label="Watch history"
            data-watch-cards
        >
            <template #card="{ item: activity }">
                <div class="flex flex-col gap-2" :data-watch-card="activity.id">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-medium break-words">
                                {{ activity.media_title ?? '—' }}
                            </div>
                            <div
                                v-if="activity.series_title"
                                class="text-[11.5px] break-words text-muted-foreground"
                            >
                                {{ activity.series_title }}
                            </div>
                        </div>
                        <Pill v-if="activity.media_type">{{
                            activity.media_type
                        }}</Pill>
                        <span
                            v-else
                            class="text-fg-subtle"
                            :data-watch-card-no-type="activity.id"
                            >—</span
                        >
                    </div>
                    <div
                        class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[12px] text-muted-foreground"
                    >
                        <span class="flex items-center gap-1.5">
                            <InitialsAvatar
                                :name="activity.emby_username ?? '?'"
                                :size="18"
                            />
                            {{ activity.emby_username ?? '—' }}
                        </span>
                        <TimeStamp
                            :iso="activity.created_at"
                            class="font-mono-tabular text-[11.5px]"
                        />
                        <span class="font-mono-tabular">{{
                            ticksToText(activity.play_position)
                        }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div
                            class="h-1 flex-1 overflow-hidden rounded-full bg-bg-elev"
                        >
                            <div
                                :class="[
                                    'h-full rounded-full',
                                    completionPct(activity) < 50
                                        ? 'bg-warning'
                                        : 'bg-accent',
                                ]"
                                :style="{
                                    width: `${completionPct(activity)}%`,
                                }"
                            />
                        </div>
                        <span
                            class="font-mono-tabular w-10 text-right text-[11.5px]"
                            >{{ Math.round(completionPct(activity)) }}%</span
                        >
                    </div>
                    <div
                        v-if="activity.can_toggle_played === true"
                        class="flex justify-end gap-2"
                    >
                        <Button
                            variant="outline"
                            size="sm"
                            class="h-9 text-xs"
                            :disabled="togglingPlayed === activity.id"
                            :data-watch-card-played="activity.id"
                            @click="setPlayed(activity, true)"
                        >
                            Mark played
                        </Button>
                        <Button
                            variant="outline"
                            size="sm"
                            class="h-9 text-xs"
                            :disabled="togglingPlayed === activity.id"
                            :data-watch-card-unplayed="activity.id"
                            @click="setPlayed(activity, false)"
                        >
                            Mark unplayed
                        </Button>
                    </div>
                </div>
            </template>
        </PhoneCardList>

        <!-- Pagination -->
        <div
            v-if="activities.links.length > 3"
            class="flex flex-wrap items-center gap-2"
        >
            <Button
                v-for="(link, index) in activities.links"
                :key="index"
                variant="outline"
                size="sm"
                :disabled="!link.url"
                :data-watch-page="link.label"
                :class="link.active ? 'bg-accent text-accent-foreground' : ''"
                @click="goToPage(link.url)"
            >
                <span v-html="link.label" />
            </Button>
        </div>
    </div>
</template>
