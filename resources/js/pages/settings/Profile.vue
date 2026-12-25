<script setup lang="ts">
import { Form, Head, Link, router, usePage } from '@inertiajs/vue3';
import { Link2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import UserLinkController from '@/actions/App/Http/Controllers/Emby/UserLinkController';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import InputError from '@/components/InputError.vue';
import {
    Field,
    Pill,
    SettingsGrid,
    SettingsRow,
    SvcChip,
} from '@/components/mm';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Separator } from '@/components/ui/separator';
import { useConfirm } from '@/composables/useConfirm';
import { setPassword } from '@/routes/auth';
import { edit } from '@/routes/profile';
import { send } from '@/routes/verification';

interface EmbyLink {
    id: number;
    emby_username: string;
    created_at: string | null;
}

type Props = {
    mustVerifyEmail: boolean;
    hasPassword: boolean;
    status?: string;
    embyLinks: EmbyLink[];
};

defineProps<Props>();

defineOptions({
    layout: {
        wide: true,
        breadcrumbs: [
            {
                title: 'Profile settings',
                href: edit(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);

// The server stores the address trimmed and in lowercase, and asks for the
// current password only when that differs from the stored one.
const email = ref(user.value.email);
const emailChanged = computed(
    () => email.value.trim().toLowerCase() !== user.value.email,
);

const { confirm } = useConfirm();

async function unlinkEmby(link: EmbyLink): Promise<void> {
    const confirmed = await confirm({
        title: `Unlink Emby account "${link.emby_username}"?`,
        confirmLabel: 'Unlink',
        destructive: true,
    });

    if (!confirmed) {
        return;
    }

    router.delete(UserLinkController.destroy.url(link.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Profile settings" />

    <h1 class="sr-only">Profile settings</h1>

    <div class="flex flex-col gap-6">
        <div>
            <div class="mb-1.5 text-[13px] text-muted-foreground">
                Settings <span class="text-fg-subtle">/</span> Profile
            </div>
            <h2 class="text-[18px] leading-tight font-semibold tracking-tight">
                Profile information
            </h2>
            <p class="mt-1 max-w-[640px] text-[13px] text-muted-foreground">
                Update your name and email address.
            </p>
        </div>

        <Form
            v-bind="ProfileController.update.form()"
            v-slot="{ errors, processing }"
            class="rounded-xl border border-border bg-card p-6"
        >
            <SettingsGrid>
                <SettingsRow>
                    <template #label>
                        <Field
                            for="name"
                            label="Name"
                            hint="Shown across the app and in audit logs."
                        >
                            <span />
                        </Field>
                    </template>
                    <div>
                        <Input
                            id="name"
                            aria-describedby="name-hint"
                            class="h-8 max-w-[360px] text-sm"
                            name="name"
                            :default-value="user.name"
                            required
                            autocomplete="name"
                            placeholder="Full name"
                        />
                        <InputError :message="errors.name" class="mt-1" />
                    </div>
                </SettingsRow>

                <Separator class="col-span-full xl:hidden" />

                <SettingsRow>
                    <template #label>
                        <Field
                            for="email"
                            label="Email"
                            hint="Used for sign-in and account notifications."
                        >
                            <span />
                        </Field>
                    </template>
                    <div>
                        <Input
                            id="email"
                            aria-describedby="email-hint"
                            type="email"
                            class="h-8 max-w-[360px] text-sm"
                            name="email"
                            v-model="email"
                            required
                            autocomplete="username"
                            placeholder="Email address"
                        />
                        <InputError :message="errors.email" class="mt-1" />

                        <div
                            v-if="mustVerifyEmail && !user.email_verified_at"
                            class="mt-2 text-[12px] text-muted-foreground"
                        >
                            Email address is unverified.
                            <Link
                                :href="send()"
                                as="button"
                                class="text-foreground underline decoration-border underline-offset-4 transition-colors hover:decoration-current"
                            >
                                Resend verification email.
                            </Link>
                        </div>

                        <div
                            v-if="status === 'verification-link-sent'"
                            class="mt-2 text-[12px] font-medium text-svc-emby"
                        >
                            New verification link sent.
                        </div>
                    </div>
                </SettingsRow>

                <template v-if="emailChanged">
                    <Separator class="col-span-full xl:hidden" />

                    <SettingsRow data-email-password>
                        <template #label>
                            <Field
                                for="current-password"
                                label="Current password"
                                hint="Needed to change your email address."
                            >
                                <span />
                            </Field>
                        </template>
                        <div>
                            <PasswordInput
                                v-if="hasPassword"
                                id="current-password"
                                aria-describedby="current-password-hint"
                                name="current_password"
                                class="max-w-[360px]"
                                input-class="h-8 text-sm"
                                required
                                autocomplete="current-password"
                                placeholder="Current password"
                            />
                            <p v-else class="text-[12px] text-muted-foreground">
                                Your account has no password yet.
                                <Link
                                    :href="setPassword()"
                                    class="text-foreground underline decoration-border underline-offset-4 transition-colors hover:decoration-current"
                                >
                                    Set one first.
                                </Link>
                            </p>
                            <InputError
                                :message="errors.current_password"
                                class="mt-1"
                            />
                        </div>
                    </SettingsRow>
                </template>

                <div class="col-span-full flex justify-end pt-2">
                    <Button
                        size="sm"
                        type="submit"
                        :disabled="processing || (emailChanged && !hasPassword)"
                        class="h-8 text-xs"
                        data-test="update-profile-button"
                    >
                        Save
                    </Button>
                </div>
            </SettingsGrid>
        </Form>

        <div>
            <h2 class="text-[18px] leading-tight font-semibold tracking-tight">
                Emby account
            </h2>
            <p class="mt-1 max-w-[640px] text-[13px] text-muted-foreground">
                Link your Emby login so playback events show up in your watch
                history.
            </p>
        </div>

        <div
            class="max-w-2xl space-y-4 rounded-xl border border-border bg-card p-6"
            data-settings-capped
        >
            <div
                v-for="link in embyLinks"
                :key="link.id"
                :data-emby-link="link.id"
                class="flex items-center justify-between gap-4"
            >
                <div class="flex items-center gap-2.5">
                    <SvcChip id="emby" />
                    <div>
                        <div class="text-[14px] font-semibold">
                            {{ link.emby_username }}
                        </div>
                        <div
                            class="font-mono-tabular text-[11.5px] text-muted-foreground"
                        >
                            Linked
                            {{
                                link.created_at
                                    ? new Date(
                                          link.created_at,
                                      ).toLocaleDateString()
                                    : '—'
                            }}
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <Pill variant="ok" dot>connected</Pill>
                    <Button
                        variant="destructive"
                        size="sm"
                        class="h-8 text-xs"
                        data-emby-unlink
                        @click="unlinkEmby(link)"
                    >
                        Unlink
                    </Button>
                </div>
            </div>

            <Separator v-if="embyLinks.length" />

            <Form
                v-bind="UserLinkController.store.form()"
                v-slot="{ errors, processing }"
                class="space-y-4"
            >
                <SettingsRow>
                    <template #label>
                        <Field
                            for="emby-username"
                            label="Emby username"
                            hint="The display name you use to sign in to Emby."
                        >
                            <span />
                        </Field>
                    </template>
                    <div>
                        <Input
                            id="emby-username"
                            aria-describedby="emby-username-hint"
                            class="h-8 max-w-[360px] text-sm"
                            name="emby_username"
                            required
                            placeholder="rachel"
                        />
                        <InputError
                            :message="errors.emby_username"
                            class="mt-1"
                        />
                    </div>
                </SettingsRow>
                <Separator />
                <SettingsRow>
                    <template #label>
                        <Field
                            for="emby-password"
                            label="Emby password"
                            hint="Verifies it's actually you. Stored only as a session check, not retained."
                        >
                            <span />
                        </Field>
                    </template>
                    <div>
                        <PasswordInput
                            id="emby-password"
                            aria-describedby="emby-password-hint"
                            name="password"
                            class="max-w-[360px]"
                            input-class="h-8 text-sm"
                            required
                            placeholder="Emby password"
                        />
                        <InputError :message="errors.password" class="mt-1" />
                    </div>
                </SettingsRow>
                <div class="flex justify-end">
                    <Button
                        size="sm"
                        type="submit"
                        :disabled="processing"
                        class="h-8 text-xs"
                    >
                        <Link2 class="size-3.5" />
                        Link Emby account
                    </Button>
                </div>
            </Form>
        </div>

        <div class="max-w-2xl" data-settings-capped>
            <DeleteUser />
        </div>
    </div>
</template>
