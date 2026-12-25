<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import AIChatController from '@/actions/App/Http/Controllers/AI/ChatController';
import ChatModelOptionsController from '@/actions/App/Http/Controllers/AI/ChatModelOptionsController';
import ChatTemplateController from '@/actions/App/Http/Controllers/AI/ChatTemplateController';
import ChatTemplatePreviewController from '@/actions/App/Http/Controllers/AI/ChatTemplatePreviewController';
import ChatToolGroupsController from '@/actions/App/Http/Controllers/AI/ChatToolGroupsController';
import ModelSelect from '@/components/ai/ModelSelect.vue';
import ReasoningSelect from '@/components/ai/ReasoningSelect.vue';
import type { ModelOptions, ToolGroupOption } from '@/components/ai/types';
import {
    buildToken,
    extractTokenNames,
    humanizeVariableName,
    insertAtSelection,
    TemplateHelp,
    TemplatePreview,
    VariableLedger,
    VariableRow,
} from '@/components/chat-templates';
import type {
    ChatTemplate,
    ChatTemplateVariable,
    ChatTemplateVariableKind,
    PreviewModeOption,
    PreviewResponse,
    PreviewSegment,
    VariableTypeOption,
} from '@/components/chat-templates';
import InputError from '@/components/InputError.vue';
import { Field, SegmentedControl, Toggle } from '@/components/mm';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { jsonRequest } from '@/lib/http';
import { dashboard } from '@/routes';
import type {
    AiReasoningLevel,
    ChatTemplatePreviewMode,
    ToolGroup,
} from '@/typefinder';

const props = defineProps<{
    template: ChatTemplate | null;
    prefillBody: string;
    variableTypes: VariableTypeOption[];
    previewModes: PreviewModeOption[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Assistant', href: dashboard().url },
            { title: 'AI Assistant', href: AIChatController.index.url() },
            { title: 'Templates', href: ChatTemplateController.index.url() },
        ],
    },
});

const form = useForm({
    name: props.template?.name ?? '',
    body: props.template?.body ?? props.prefillBody,
    variables: [...(props.template?.variables ?? [])] as ChatTemplateVariable[],
    auto_send: props.template?.auto_send ?? false,
    pinned: props.template?.pinned ?? false,
    preset: {
        provider: props.template?.preset?.provider ?? null,
        model: props.template?.preset?.model ?? null,
        reasoning: props.template?.preset?.reasoning ?? null,
    } as {
        provider: string | null;
        model: string | null;
        reasoning: AiReasoningLevel | null;
    },
    tool_groups: [...(props.template?.tool_groups ?? [])],
});

const toolGroupOptions = ref<ToolGroupOption[]>([]);

function setToolGroup(value: ToolGroup, checked: boolean): void {
    form.tool_groups = checked
        ? [...form.tool_groups.filter((group) => group !== value), value]
        : form.tool_groups.filter((group) => group !== value);
}

const modelOptions = ref<ModelOptions | null>(null);

/** ModelSelect speaks '' for "inherit"; the form stores null. */
function setPresetProvider(value: string): void {
    form.preset.provider = value === '' ? null : value;
}

function setPresetModel(value: string): void {
    form.preset.model = value === '' ? null : value;
}

/** Settings for names whose token was removed, restored if it comes back. */
const remembered = new Map<string, ChatTemplateVariable>();

function defaultVariable(name: string): ChatTemplateVariable {
    return {
        name,
        label: humanizeVariableName(name),
        type: 'text',
        default: null,
        options: null,
    };
}

watch(
    () => form.body,
    (body) => {
        for (const variable of form.variables) {
            remembered.set(variable.name, variable);
        }

        form.variables = extractTokenNames(body).map(
            (name) =>
                form.variables.find((v) => v.name === name) ??
                remembered.get(name) ??
                defaultVariable(name),
        );
    },
    { immediate: true },
);

const bodyInput = ref<HTMLTextAreaElement | null>(null);

/** Until the message box has had focus its selection means nothing, so inserts append. */
const bodyWasFocused = ref(false);

async function insertIntoBody(token: string): Promise<void> {
    const el = bodyInput.value;
    const atEnd = form.body.length;
    const { text, caret } = insertAtSelection(
        form.body,
        bodyWasFocused.value && el ? el.selectionStart : atEnd,
        bodyWasFocused.value && el ? el.selectionEnd : atEnd,
        token,
    );

    form.body = text;

    await nextTick();
    el?.focus();
    el?.setSelectionRange(caret, caret);
}

/** Seeds the settings the body watcher picks up, so the new row starts with the chosen type. */
function addVariable(name: string, type: ChatTemplateVariableKind): void {
    remembered.set(name, {
        name,
        label: humanizeVariableName(name),
        type,
        default: null,
        options: type === 'choice' ? [] : null,
    });

    void insertIntoBody(buildToken(name));
}

function rowErrors(index: number): Record<string, string | undefined> {
    const errors = form.errors as Record<string, string | undefined>;
    const prefix = `variables.${index}.`;

    return Object.fromEntries(
        Object.entries(errors)
            .filter(([key]) => key.startsWith(prefix))
            .map(([key, message]) => [key.slice(prefix.length), message]),
    );
}

function updateVariable(index: number, variable: ChatTemplateVariable): void {
    form.variables = form.variables.map((current, i) =>
        i === index ? variable : current,
    );
}

const PREVIEW_MODE_KEY = 'mm.chat-templates.preview-mode';
const previewMode = ref<ChatTemplatePreviewMode>('example');

function setPreviewMode(mode: ChatTemplatePreviewMode): void {
    previewMode.value = mode;

    try {
        localStorage.setItem(PREVIEW_MODE_KEY, mode);
    } catch {
        // localStorage full or disabled — the choice lasts for this visit.
    }
}

const previewSegments = ref<PreviewSegment[]>([]);
const previewErrors = ref<Record<string, string[]>>({});
const previewFailed = ref(false);
let previewRequest = 0;

const refreshPreview = useDebounceFn(async (): Promise<void> => {
    const request = ++previewRequest;

    try {
        const response = await jsonRequest<PreviewResponse>(
            'POST',
            ChatTemplatePreviewController.url(),
            {
                body: form.body,
                variables: form.variables,
                mode: previewMode.value,
            },
        );

        if (request !== previewRequest) {
            return;
        }

        previewSegments.value = response.segments;
        previewErrors.value = response.errors;
        previewFailed.value = false;
    } catch {
        if (request === previewRequest) {
            previewFailed.value = true;
        }
    }
}, 300);

watch(
    () => [form.body, form.variables, previewMode.value],
    () => {
        void refreshPreview();
    },
    { deep: true },
);

// The first preview waits for the browser: during SSR setup the fetch has no
// server to reach and would only fail. The stored mode is read here too, so
// the server-rendered markup matches the first client render.
onMounted(() => {
    try {
        const stored = localStorage.getItem(PREVIEW_MODE_KEY);

        if (props.previewModes.some((mode) => mode.value === stored)) {
            previewMode.value = stored as ChatTemplatePreviewMode;
        }
    } catch {
        // localStorage disabled — keep example values.
    }

    void refreshPreview();

    void jsonRequest<ModelOptions>('GET', ChatModelOptionsController.url())
        .then((options) => {
            modelOptions.value = options;
        })
        .catch(() => {
            toast.error('Could not load the model options.');
        });

    void jsonRequest<{ groups: ToolGroupOption[] }>(
        'GET',
        ChatToolGroupsController.url(),
    )
        .then((response) => {
            toolGroupOptions.value = response.groups;
        })
        .catch(() => {
            toast.error('Could not load the tool groups.');
        });
});

// Rows the left column fills, in DOM order:
// name, message, [variables], toggles, [preset], [tool groups]
// The sticky Preview spans them from the row below the heading, and the last
// one is flexible so a tall Preview never stretches the blocks beside it.
const leftBlockCount = computed(
    () =>
        2 +
        (form.variables.length > 0 ? 1 : 0) +
        1 +
        (modelOptions.value ? 1 : 0) +
        (toolGroupOptions.value.length > 0 ? 1 : 0),
);

const gridStyle = computed(() => ({
    '--preview-span': leftBlockCount.value,
    gridTemplateRows: `${'auto '.repeat(leftBlockCount.value)}minmax(0, 1fr)`,
}));

function save(): void {
    if (props.template) {
        form.patch(ChatTemplateController.update.url(props.template.id));

        return;
    }

    form.post(ChatTemplateController.store.url());
}
</script>

<template>
    <Head :title="template ? 'Edit template' : 'New template'" />

    <form
        class="max-w-[900px] space-y-6 p-6 xl:grid xl:max-w-none xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] xl:space-y-0 xl:gap-x-8 xl:gap-y-6"
        :style="gridStyle"
        data-template-editor
        @submit.prevent="save"
    >
        <div class="grid gap-3 xl:col-span-2">
            <h1 class="text-[20px] font-semibold">
                {{ template ? 'Edit template' : 'New template' }}
            </h1>
            <TemplateHelp :default-open="template === null" />
        </div>

        <label
            class="grid gap-1.5 text-[12.5px] font-medium xl:col-start-1 xl:self-start"
        >
            Name
            <Input v-model="form.name" class="h-9" data-template-name />
            <InputError :message="form.errors.name" />
        </label>

        <div
            class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_280px] xl:col-start-1 xl:grid-cols-1 xl:self-start 2xl:grid-cols-[minmax(0,1fr)_280px]"
        >
            <label class="grid content-start gap-1.5 text-[12.5px] font-medium">
                Message
                <textarea
                    ref="bodyInput"
                    v-model="form.body"
                    rows="8"
                    class="rounded-md border border-input bg-background px-3 py-2 font-mono text-[13px]"
                    data-template-body
                    @focus="bodyWasFocused = true"
                />
                <span data-template-body-error>
                    <InputError :message="form.errors.body" />
                </span>
            </label>
            <VariableLedger
                :variables="form.variables"
                :types="variableTypes"
                @insert="insertIntoBody"
                @add="addVariable"
            />
        </div>

        <section
            v-if="form.variables.length > 0"
            class="grid gap-2 xl:col-start-1 xl:self-start"
        >
            <h2 class="text-[13px] font-semibold">Variables</h2>
            <VariableRow
                v-for="(variable, index) in form.variables"
                :key="variable.name"
                :model-value="variable"
                :types="variableTypes"
                :errors="rowErrors(index)"
                @update:model-value="updateVariable(index, $event)"
            />
        </section>

        <!-- top-17 (4.25rem) is the sticky header's h-13 plus 1rem; max-h (100vh - 5.5rem) leaves 1.25rem below. -->
        <section
            class="grid gap-2 xl:sticky xl:top-17 xl:col-start-2 xl:[grid-row:2/span_var(--preview-span)] xl:max-h-[calc(100vh-5.5rem)] xl:grid-rows-[auto_minmax(0,1fr)] xl:self-start"
            data-template-preview-section
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-[13px] font-semibold">Preview</h2>
                <SegmentedControl
                    :options="previewModes"
                    :model-value="previewMode"
                    option-attribute="preview-mode"
                    aria-label="Preview shows"
                    @update:model-value="setPreviewMode"
                />
            </div>
            <TemplatePreview
                :segments="previewSegments"
                :errors="previewErrors"
                :failed="previewFailed"
                class="xl:min-h-0 xl:grid-rows-[minmax(0,1fr)_auto]"
            />
        </section>

        <div class="grid gap-6 sm:grid-cols-2 xl:col-start-1 xl:self-start">
            <Field
                for="template-auto-send"
                label="Send right away"
                hint="When you pick this template, send it immediately instead of putting it in the message box."
                data-template-auto-send
            >
                <Toggle
                    id="template-auto-send"
                    aria-describedby="template-auto-send-hint"
                    v-model="form.auto_send"
                    aria-labelledby="template-auto-send-label"
                />
            </Field>
            <Field
                for="template-pinned"
                label="Show on new chats"
                hint="Show as a shortcut on an empty chat."
                data-template-pinned
            >
                <Toggle
                    id="template-pinned"
                    aria-describedby="template-pinned-hint"
                    v-model="form.pinned"
                    aria-labelledby="template-pinned-label"
                />
            </Field>
        </div>

        <Field
            v-if="modelOptions"
            label-id="template-preset-label"
            label="Model preset"
            hint="Applied when this template starts a new conversation. Leave both on Conversation default to use the chat defaults."
            data-template-preset
            class="xl:col-start-1 xl:self-start"
        >
            <div
                role="group"
                aria-labelledby="template-preset-label"
                aria-describedby="template-preset-label-hint"
                class="grid gap-2 sm:max-w-md"
            >
                <ModelSelect
                    :models="modelOptions.models"
                    id="template-preset-model"
                    inherit-label="Conversation default"
                    aria-label="Model"
                    :provider="form.preset.provider ?? ''"
                    :model="form.preset.model ?? ''"
                    @update:provider="setPresetProvider"
                    @update:model="setPresetModel"
                />
                <ReasoningSelect
                    v-model="form.preset.reasoning"
                    :levels="modelOptions.reasoningLevels"
                    id="template-preset-reasoning"
                    inherit-label="Conversation default"
                    aria-label="Reasoning"
                />
                <InputError :message="form.errors['preset.model']" />
                <InputError :message="form.errors['preset.provider']" />
            </div>
        </Field>

        <Field
            v-if="toolGroupOptions.length > 0"
            label-id="template-tool-groups-label"
            label="Tool groups"
            hint="Pinned to the chat when you use this template, on a new or an existing chat. Groups that are not available are skipped."
            data-template-tool-groups
            class="xl:col-start-1 xl:self-start"
        >
            <div
                role="group"
                aria-labelledby="template-tool-groups-label"
                aria-describedby="template-tool-groups-label-hint"
                class="grid gap-2 sm:max-w-md"
            >
                <label
                    v-for="group in toolGroupOptions"
                    :key="group.value"
                    class="flex items-center gap-2 text-[13px] touch:min-h-10"
                >
                    <Checkbox
                        :model-value="form.tool_groups.includes(group.value)"
                        :data-template-tool-group="group.value"
                        @update:model-value="
                            setToolGroup(group.value, $event === true)
                        "
                    />
                    {{ group.label }}
                    <span
                        v-if="!group.available"
                        class="text-[12px] text-muted-foreground"
                        >not available</span
                    >
                </label>
                <InputError :message="form.errors.tool_groups" />
            </div>
        </Field>

        <div class="flex gap-2 xl:col-span-2">
            <Button type="submit" :disabled="form.processing" data-template-save
                >Save template</Button
            >
            <Button variant="ghost" as-child>
                <Link :href="ChatTemplateController.index.url()">Cancel</Link>
            </Button>
        </div>
    </form>
</template>
