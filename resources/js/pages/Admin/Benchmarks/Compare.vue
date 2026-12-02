<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import BenchmarkRunController from '@/actions/App/Http/Controllers/Admin/BenchmarkRunController';
import {
    CompareCaseGrid,
    CompareOutputsDialog,
    CompareRunBar,
    CompareTaskTable,
    compareState,
    compareUrl,
    NeutralJudgePanel,
    pairKey,
    ResultDrawer,
    withoutLinePairs,
} from '@/components/benchmarks';
import type {
    BenchmarkCompareOutput,
    BenchmarkComparison,
    BenchmarkComparisonLine,
    BenchmarkJudgeOptions,
    BenchmarkNeutralRejudgeSummary,
    BenchmarkPickableRun,
    BenchmarkResultDetail,
    CompareState,
} from '@/components/benchmarks';
import { dashboard } from '@/routes';

const props = defineProps<{
    comparison: BenchmarkComparison;
    rejudge: BenchmarkNeutralRejudgeSummary | null;
    pickableRuns: BenchmarkPickableRun[];
    judgeOptions: BenchmarkJudgeOptions;
    resultDetail?: BenchmarkResultDetail;
    outputs?: BenchmarkCompareOutput[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Admin', href: dashboard().url },
            { title: 'Benchmarks', href: BenchmarkRunController.index.url() },
        ],
    },
});

const state = computed(() => compareState(props.comparison));

function visit(next: Partial<CompareState>): void {
    router.get(
        compareUrl({ ...state.value, ...next }),
        {},
        // preserveState keeps each table's own choices (metric, "Show all cases")
        // across a score source, run or pair change instead of remounting them,
        // including a click made while the visit is still in flight.
        { preserveScroll: true, preserveState: true },
    );
}

const REJUDGE_POLL_MS = 3_000;

const { start: startPolling, stop: stopPolling } = usePoll(
    REJUDGE_POLL_MS,
    { only: ['comparison', 'rejudge'] },
    { autoStart: false },
);

watch(
    () => props.rejudge?.status === 'running',
    (running) => {
        if (running) {
            startPolling();
        } else {
            stopPolling();
        }
    },
    { immediate: true },
);

function changeRuns(runs: number[], baseline: number): void {
    visit({ runs, baseline });
}

function pair(
    line: BenchmarkComparisonLine,
    other: BenchmarkComparisonLine,
): void {
    visit({ pairs: [...state.value.pairs, pairKey(line, other)] });
}

function unpair(line: BenchmarkComparisonLine): void {
    visit({ pairs: withoutLinePairs(state.value.pairs, line) });
}

const drawerOpen = ref(false);
const drawerLoading = ref(false);
const drawerRunId = ref<number | null>(null);
const selectedResultId = ref<number | null>(null);

const drawerDetail = computed(() =>
    props.resultDetail?.results.some(
        (result) => result.result_id === selectedResultId.value,
    )
        ? props.resultDetail
        : null,
);

const drawerCandidates = computed(
    () =>
        props.comparison.runs.find((run) => run.id === drawerRunId.value)
            ?.candidates ?? [],
);

function openResult(resultId: number, runId: number): void {
    selectedResultId.value = resultId;
    drawerRunId.value = runId;
    drawerOpen.value = true;
    drawerLoading.value = true;

    router.reload({
        only: ['resultDetail'],
        data: { result: resultId },
        onFinish: () => {
            drawerLoading.value = false;
        },
    });
}

const outputsOpen = ref(false);
const outputsLoading = ref(false);
const outputIds = ref<number[]>([]);

const shownOutputs = computed(() =>
    props.outputs &&
    outputIds.value.every((id) =>
        props.outputs!.some((output) => output.result_id === id),
    )
        ? props.outputs
        : null,
);

function compareOutputs(baselineResultId: number, otherResultId: number): void {
    outputIds.value = [baselineResultId, otherResultId];
    outputsOpen.value = true;
    outputsLoading.value = true;

    router.reload({
        only: ['outputs'],
        data: { outputs: `${baselineResultId},${otherResultId}` },
        onFinish: () => {
            outputsLoading.value = false;
        },
    });
}
</script>

<template>
    <Head title="Compare runs" />

    <div class="flex min-w-0 flex-col gap-6 p-5" data-compare-page>
        <div>
            <h1 class="text-[20px] font-semibold">Compare runs</h1>
            <p class="mt-1 text-[12.5px] text-muted-foreground">
                Figures count only the cases every run has; deltas are against
                the baseline.
            </p>
        </div>

        <CompareRunBar
            :runs="comparison.runs"
            :pickable-runs="pickableRuns"
            @change="changeRuns"
        />

        <NeutralJudgePanel
            :comparison="comparison"
            :rejudge="rejudge"
            :judge-options="judgeOptions"
            @scores="(scores) => visit({ scores })"
        />

        <p
            v-if="comparison.tasks.length === 0"
            class="text-[13px] text-muted-foreground"
        >
            These runs have no results to compare.
        </p>

        <section
            v-for="task in comparison.tasks"
            :key="task.task"
            class="grid min-w-0 gap-3"
            :data-compare-task="task.task"
        >
            <header class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <h2 class="text-[15px] font-semibold">{{ task.task_label }}</h2>
                <p
                    class="text-[12.5px] text-muted-foreground"
                    data-compare-task-counts
                >
                    {{ task.common_cases }} cases common to all runs ·
                    {{ task.excluded_cases }} excluded
                </p>
            </header>
            <p
                v-if="task.rows.length === 0"
                class="text-[13px] text-muted-foreground"
                data-compare-task-empty
            >
                These runs share no cases for this task
            </p>
            <template v-else>
                <CompareTaskTable
                    :task="task"
                    :runs="comparison.runs"
                    :lines="comparison.lines"
                    @pair="pair"
                    @unpair="unpair"
                />
                <CompareCaseGrid
                    :task="task"
                    :runs="comparison.runs"
                    :lines="comparison.lines"
                    @open-result="openResult"
                    @compare-outputs="compareOutputs"
                />
            </template>
        </section>

        <ResultDrawer
            v-model:open="drawerOpen"
            :detail="drawerDetail"
            :candidates="drawerCandidates"
            :loading="drawerLoading"
        />
        <CompareOutputsDialog
            v-model:open="outputsOpen"
            :outputs="shownOutputs"
            :loading="outputsLoading"
        />
    </div>
</template>
