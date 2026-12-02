<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Check,
    Filter,
    Inbox,
    RefreshCcw,
    X,
} from '@lucide/vue';
import { computed, onMounted, ref, watch } from 'vue';
import ActionRequestController from '@/actions/App/Http/Controllers/Actions/ActionRequestController';
import ActivityLogController from '@/actions/App/Http/Controllers/ActivityLogController';
import {
    InitialsAvatar,
    LiveDot,
    PageHeader,
    Pill,
    Poster,
    StatCard,
    SvcChip,
    TimeStamp,
} from '@/components/mm';
import { DropdownMenuItem } from '@/components/ui/dropdown-menu';
import { Skeleton } from '@/components/ui/skeleton';
import { useCan } from '@/composables/useCan';
import { useDashboardStats } from '@/composables/useDashboardStats';
import { useRealtimeList } from '@/composables/useRealtimeList';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes';
import type { ActivityLogResource } from '@/typefinder';

type ActivityItem = ActivityLogResource;

interface ServiceItem {
    id: number;
    type: string;
    name: string;
    health: 'healthy' | 'unhealthy' | 'unknown' | string;
    version: string | null;
    latest_version: string | null;
    last_seen_at: string | null;
    is_active: boolean;
    latency_spark: number[];
    avg_latency_ms: number | null;
}

interface NowPlayingItem {
    media_title: string | null;
    series_title: string | null;
    emby_username: string | null;
    media_type: string;
    action: string;
    play_position: number | null;
    duration_ticks: number | null;
}

interface PendingApproval {
    id: number;
    type: string;
    target_service: string;
    subject_label: string;
    description: string | null;
    requested_by: string;
    trigger: string;
    created_at: string | null;
}

const props = defineProps<{
    stats: {
        activeServices: number;
        totalServices: number;
        healthyServices: number;
        recentWebhooks: number;
        pendingActions: number;
        failedActions: number;
        recentActions: number;
    };
    services: ServiceItem[];
    recentActivity: ActivityItem[];
    pendingApprovals: PendingApproval[];
    sparklines: {
        webhooks: number[];
        actions: number[];
        failed_actions: number[];
        streams: number[];
    };
    nowPlaying?: NowPlayingItem[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Overview', href: dashboard().url },
            { title: 'Dashboard', href: dashboard().url },
        ],
    },
});

const page = usePage();
const { can } = useCan();
const canManageLibrary = computed(() => can('manage-library'));
const userName = computed(() => page.props.auth.user?.name ?? 'there');

const greeting = computed(() => {
    const h = new Date().getHours();

    if (h < 5) {
        return 'Late night';
    }

    if (h < 12) {
        return 'Good morning';
    }

    if (h < 17) {
        return 'Good afternoon';
    }

    if (h < 22) {
        return 'Good evening';
    }

    return 'Late night';
});

const { stats: liveStats, subscribe: subscribeStats } = useDashboardStats();

/**
 * The feeds this dashboard lists, matching what the server rendered
 * (ActivityLog::scopeVisibleTo()): everyone's activity for manage-library
 * users, plus the admin-only audit rows for admins; a viewer only their own
 * rows, which ActivityLogCreated also sends to their private user channel.
 */
function activityChannels(): string[] {
    if (!canManageLibrary.value) {
        return [`App.Models.User.${page.props.auth.user.id}`];
    }

    return can('admin') ? ['activity', 'activity.audit'] : ['activity'];
}

const {
    items: liveActivity,
    reseed: reseedActivity,
    subscribe: subscribeActivity,
} = useRealtimeList<ActivityItem, 'ActivityLogCreated'>({
    channel: activityChannels(),
    event: 'ActivityLogCreated',
    keyField: 'id',
    initial: props.recentActivity,
    cap: 10,
    // A restored connection re-reads the rows; the watcher below reseeds.
    refresh: (done) =>
        router.reload({ only: ['recentActivity'], onFinish: done }),
});

watch(
    () => props.recentActivity,
    (rows) => reseedActivity(rows),
);

const recentActions = computed(
    () => liveStats.value?.recentActions ?? props.stats.recentActions,
);
const failedActions = computed(
    () => liveStats.value?.failedActions ?? props.stats.failedActions,
);
const recentWebhooks = computed(
    () => liveStats.value?.recentWebhooks ?? props.stats.recentWebhooks,
);
const pendingActions = computed(
    () => liveStats.value?.pendingActions ?? props.stats.pendingActions,
);

const isLoadingNowPlaying = computed(() => props.nowPlaying === undefined);
const currentNowPlaying = computed(() => props.nowPlaying ?? []);

const totalServices = computed(() => props.services.length || 1);
const healthyServices = computed(
    () =>
        props.services.filter((service) => service.health === 'healthy').length,
);

// Hourly buckets pulled from webhook_events / action_requests /
// emby_activities by DashboardMetricsRepository — oldest first.
const webhookSpark = computed<number[]>(() => props.sparklines.webhooks);
const actionSpark = computed<number[]>(() => props.sparklines.actions);
const streamSpark = computed<number[]>(() => props.sparklines.streams);

const refreshing = ref(false);

function refresh() {
    if (refreshing.value) {
        return;
    }

    refreshing.value = true;
    router.reload({
        only: [
            'stats',
            'services',
            'sparklines',
            'nowPlaying',
            'pendingApprovals',
        ],
        onFinish: () => {
            refreshing.value = false;
        },
    });
}
// Per-service services-online sparkline isn't tracked yet; reuse the
// actions stream as a coarse "activity" line for that card.
const servicesSpark = computed<number[]>(() => props.sparklines.actions);

function formatTicks(ticks: number | null): string {
    if (!ticks) {
        return '0:00';
    }

    const totalSec = Math.floor(ticks / 10_000_000);
    const h = Math.floor(totalSec / 3600);
    const m = Math.floor((totalSec % 3600) / 60);
    const s = totalSec % 60;

    if (h > 0) {
        return `${h}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    return `${m}:${String(s).padStart(2, '0')}`;
}

function progressPct(item: NowPlayingItem): number {
    if (!item.duration_ticks || !item.play_position) {
        return 0;
    }

    return Math.min(100, (item.play_position / item.duration_ticks) * 100);
}

function svcId(serviceType: string): string {
    const t = serviceType.toLowerCase();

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

    return t;
}

function actionLabel(type: string): string {
    return type.replace(/_/g, ' ');
}

function isDestructive(type: string): boolean {
    return /delete|remove|destroy/.test(type);
}

onMounted(() => {
    subscribeStats();
    subscribeActivity();
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-col gap-4 p-5">
        <!-- Hero -->
        <PageHeader>
            <template #title>
                <h1
                    class="text-[22px] leading-tight font-semibold tracking-tight"
                >
                    {{ greeting }}, {{ userName }}
                </h1>
            </template>
            <template #description>
                <div
                    class="mt-1 flex flex-wrap items-center gap-2 text-[13px] text-muted-foreground"
                >
                    <Pill variant="ok">
                        <LiveDot class="text-success" />
                        {{ healthyServices }} of {{ totalServices }} services
                        healthy
                    </Pill>
                    <span class="text-fg-subtle">·</span>
                    <span data-dashboard-pending-count
                        >{{ pendingActions }} actions awaiting approval</span
                    >
                    <span class="text-fg-subtle">·</span>
                    <span
                        >{{ currentNowPlaying.length }}
                        {{
                            currentNowPlaying.length === 1
                                ? 'stream'
                                : 'streams'
                        }}
                        active</span
                    >
                </div>
            </template>
            <template #secondaryActions>
                <button
                    type="button"
                    :disabled="refreshing"
                    data-dashboard-refresh
                    class="inline-flex h-7 items-center gap-1.5 rounded-md border border-border bg-card px-2 text-xs font-medium text-foreground transition-colors hover:bg-bg-hover disabled:cursor-wait disabled:opacity-60"
                    @click="refresh"
                >
                    <RefreshCcw
                        class="size-3.5"
                        :class="{ 'animate-spin': refreshing }"
                    />Refresh
                </button>
            </template>
            <template v-if="canManageLibrary" #primaryAction>
                <Link
                    :href="ActionRequestController.index.url()"
                    data-dashboard-review-queue
                    class="touch-target inline-flex h-7 items-center gap-1.5 rounded-md bg-accent px-2 text-xs font-medium text-accent-foreground transition-colors hover:bg-accent/90"
                >
                    <Inbox class="size-3.5" />Review queue
                </Link>
            </template>
            <template #menu>
                <DropdownMenuItem
                    :disabled="refreshing"
                    data-page-header-item="refresh"
                    @select="refresh"
                >
                    <RefreshCcw
                        class="size-3.5"
                        :class="{ 'animate-spin': refreshing }"
                    />Refresh
                </DropdownMenuItem>
            </template>
        </PageHeader>

        <!-- Stat Cards -->
        <div
            class="grid gap-4 max-sm:grid-cols-2 max-sm:gap-3 md:grid-cols-2 xl:grid-cols-4"
        >
            <StatCard
                label="Services online"
                :value="`${healthyServices} / ${totalServices}`"
                :hint="`${stats.activeServices} active connections`"
                :spark="servicesSpark"
            />
            <StatCard
                v-if="canManageLibrary"
                data-dashboard-webhooks-card
                label="Webhooks · 24h"
                :value="recentWebhooks.toString()"
                hint="ingest stream"
                :spark="webhookSpark"
            />
            <StatCard
                label="Actions · 24h"
                :value="recentActions.toString()"
                :hint="`${pendingActions} pending · ${failedActions} failed`"
                :spark="actionSpark"
            >
                <template v-if="failedActions > 0" #accent>
                    <Pill variant="warn"
                        >{{ failedActions }}
                        {{ failedActions === 1 ? 'failed' : 'failed' }}</Pill
                    >
                </template>
            </StatCard>
            <StatCard
                label="Streams · now"
                :value="currentNowPlaying.length.toString()"
                hint="live Emby sessions"
                :spark="streamSpark"
            />
        </div>

        <!-- Live activity + Now playing -->
        <div class="grid gap-4 lg:grid-cols-[1.5fr_1fr]">
            <!-- Live activity -->
            <div
                class="overflow-hidden rounded-xl border border-border bg-card"
            >
                <div
                    class="flex items-center justify-between border-b border-border px-4 py-3"
                >
                    <span
                        class="flex items-center gap-2 text-[12px] font-semibold tracking-[0.06em] text-muted-foreground uppercase"
                        data-dashboard-activity-heading
                    >
                        <LiveDot class="text-accent" />
                        {{
                            canManageLibrary ? 'Live activity' : 'Your activity'
                        }}
                    </span>
                    <div class="flex items-center gap-1 touch:gap-3">
                        <button
                            type="button"
                            class="touch-target inline-flex h-7 items-center gap-1.5 rounded-md px-2 text-xs font-medium text-muted-foreground transition-colors hover:bg-bg-hover hover:text-foreground"
                        >
                            <Filter class="size-3.5" />All services
                        </button>
                        <Link
                            v-if="canManageLibrary"
                            :href="ActivityLogController.index.url()"
                            class="touch-target inline-flex h-7 items-center rounded-md px-2 text-xs font-medium text-muted-foreground transition-colors hover:bg-bg-hover hover:text-foreground"
                            data-dashboard-activity-log-link
                        >
                            View log →
                        </Link>
                    </div>
                </div>
                <div
                    v-if="liveActivity.length === 0"
                    class="flex flex-col items-center gap-2 py-10 text-fg-subtle"
                >
                    <Inbox class="size-5" />
                    <span class="text-sm">No recent activity</span>
                </div>
                <div v-else>
                    <div
                        v-for="row in liveActivity"
                        :key="row.id"
                        class="flex items-center gap-3 border-b border-border px-4 py-2.5 last:border-b-0"
                        data-dashboard-activity-row
                    >
                        <TimeStamp
                            :iso="row.created_at"
                            class="font-mono-tabular w-12 shrink-0 text-[11.5px] text-fg-subtle"
                        />
                        <span
                            class="size-1.5 shrink-0 rounded-full bg-info"
                            aria-hidden="true"
                        />
                        <SvcChip
                            v-if="row.service_name"
                            :id="svcId(row.service_name)"
                            :label="row.service_name"
                        />
                        <span
                            class="min-w-0 flex-1 truncate text-[13px] text-foreground"
                        >
                            {{ row.description }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Now playing -->
            <div
                class="overflow-hidden rounded-xl border border-border bg-card"
            >
                <div
                    class="flex items-center justify-between border-b border-border px-4 py-3"
                >
                    <span
                        class="text-[12px] font-semibold tracking-[0.06em] text-muted-foreground uppercase"
                    >
                        Now playing
                    </span>
                    <span class="text-xs text-muted-foreground">
                        {{ currentNowPlaying.length }}
                        {{
                            currentNowPlaying.length === 1
                                ? 'session'
                                : 'sessions'
                        }}
                    </span>
                </div>

                <div
                    v-if="isLoadingNowPlaying"
                    class="flex flex-col gap-2 p-3"
                    data-testid="now-playing-skeleton"
                >
                    <Skeleton
                        v-for="i in 2"
                        :key="`np-skel-${i}`"
                        class="h-20 w-full rounded-md"
                    />
                </div>
                <div
                    v-else-if="currentNowPlaying.length === 0"
                    class="flex flex-col items-center gap-2 py-10 text-fg-subtle"
                >
                    <span class="text-sm">No active playback sessions</span>
                </div>
                <div v-else class="flex flex-col gap-2.5 p-3">
                    <div
                        v-for="(item, index) in currentNowPlaying"
                        :key="`np-${item.emby_username ?? 'u'}-${index}`"
                        class="flex items-center gap-3 rounded-lg border border-border p-3"
                    >
                        <Poster :hint="item.media_title ?? 'media'" size="md" />
                        <div class="min-w-0 flex-1">
                            <div class="mb-1 flex items-center gap-2">
                                <InitialsAvatar
                                    :name="item.emby_username ?? '?'"
                                    :size="20"
                                />
                                <span class="text-xs text-muted-foreground">{{
                                    item.emby_username ?? 'unknown'
                                }}</span>
                                <Pill variant="ok" class="ml-auto">
                                    <LiveDot class="text-success" />
                                    Live
                                </Pill>
                            </div>
                            <div
                                class="truncate text-sm leading-tight font-semibold"
                            >
                                {{ item.media_title ?? 'Unknown' }}
                            </div>
                            <div
                                v-if="item.series_title"
                                class="mb-2 truncate text-xs text-muted-foreground"
                            >
                                {{ item.series_title }}
                            </div>
                            <div
                                class="h-1 overflow-hidden rounded-full bg-bg-elev"
                            >
                                <div
                                    class="h-full rounded-full bg-accent"
                                    :style="{
                                        width: `${progressPct(item)}%`,
                                    }"
                                />
                            </div>
                            <div
                                class="font-mono-tabular mt-1 flex justify-between text-[11px] text-fg-subtle"
                            >
                                <span>{{
                                    formatTicks(item.play_position)
                                }}</span>
                                <span>{{
                                    formatTicks(item.duration_ticks)
                                }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service health + pending approvals -->
        <div :class="cn('grid gap-4', canManageLibrary && 'lg:grid-cols-2')">
            <!-- Service health mini -->
            <div
                class="overflow-hidden rounded-xl border border-border bg-card"
            >
                <div
                    class="flex items-center justify-between border-b border-border px-4 py-3"
                >
                    <span
                        class="text-[12px] font-semibold tracking-[0.06em] text-muted-foreground uppercase"
                        >Service health</span
                    >
                    <span class="text-xs text-muted-foreground"
                        >{{ services.length }} connections</span
                    >
                </div>
                <div
                    v-if="services.length === 0"
                    class="px-4 py-6 text-sm text-fg-subtle"
                >
                    No service connections configured.
                </div>
                <div v-else>
                    <div
                        v-for="service in services"
                        :key="service.id"
                        class="flex items-center gap-3 border-b border-border px-4 py-2.5 last:border-b-0"
                    >
                        <span
                            v-if="service.health === 'healthy'"
                            class="text-success"
                            ><Check class="size-4"
                        /></span>
                        <span
                            v-else-if="service.health === 'unhealthy'"
                            class="text-destructive"
                            ><X class="size-4"
                        /></span>
                        <span v-else class="text-warning"
                            ><AlertTriangle class="size-4"
                        /></span>
                        <span class="text-[13px] font-medium">{{
                            service.name
                        }}</span>
                        <SvcChip
                            :id="svcId(service.type)"
                            :label="service.type"
                        />
                        <span
                            v-if="service.avg_latency_ms !== null"
                            class="font-mono-tabular ml-auto text-[11px] text-fg-subtle"
                        >
                            {{ service.avg_latency_ms }}ms
                        </span>
                        <TimeStamp
                            v-else
                            :iso="service.last_seen_at"
                            class="font-mono-tabular ml-auto text-[11px] text-fg-subtle"
                        />
                        <Pill
                            v-if="
                                service.latest_version &&
                                service.version &&
                                service.latest_version !== service.version
                            "
                            variant="warn"
                            >update</Pill
                        >
                    </div>
                </div>
            </div>

            <!-- Pending approvals -->
            <div
                v-if="canManageLibrary"
                class="overflow-hidden rounded-xl border border-border bg-card"
                data-dashboard-pending-approvals
            >
                <div
                    class="flex items-center justify-between border-b border-border px-4 py-3"
                >
                    <span
                        class="text-[12px] font-semibold tracking-[0.06em] text-muted-foreground uppercase"
                        >Pending approvals</span
                    >
                    <Pill v-if="pendingActions > 0" variant="warn">{{
                        pendingActions
                    }}</Pill>
                </div>
                <div
                    v-if="pendingApprovals.length === 0"
                    class="px-4 py-6 text-sm text-fg-subtle"
                >
                    Queue is empty.
                </div>
                <div v-else>
                    <div
                        v-for="action in pendingApprovals"
                        :key="action.id"
                        class="border-b border-border px-4 py-3 last:border-b-0"
                    >
                        <div
                            class="font-mono-tabular flex items-center justify-between text-[11px] text-fg-subtle"
                        >
                            <span>act_{{ action.id }}</span>
                            <TimeStamp :iso="action.created_at" />
                        </div>
                        <div
                            class="mt-1 text-sm font-medium max-sm:break-words"
                        >
                            <span
                                :class="
                                    isDestructive(action.type)
                                        ? 'text-destructive'
                                        : 'text-info'
                                "
                                >{{ actionLabel(action.type) }}</span
                            >
                            <span class="text-fg-subtle"> · </span>
                            <span data-pending-approval-title>{{
                                action.subject_label
                            }}</span>
                        </div>
                        <p
                            v-if="action.description"
                            class="mt-1 line-clamp-2 text-[12px] text-muted-foreground"
                            data-pending-approval-description
                        >
                            {{ action.description }}
                        </p>
                        <div class="mt-1.5 flex items-center justify-between">
                            <span class="text-xs text-muted-foreground">
                                via {{ action.trigger }} · by
                                {{ action.requested_by }}
                            </span>
                            <Link
                                :href="
                                    ActionRequestController.index.url({
                                        query: { request: action.id },
                                    })
                                "
                                class="touch-target inline-flex h-6 items-center rounded-md border border-destructive/35 px-2 text-xs font-medium text-destructive transition-colors hover:bg-destructive/10"
                                :data-dashboard-review-action="action.id"
                            >
                                Review
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
