<script setup lang="ts">
import { router, useHttp } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

import InputError from '@/components/InputError.vue';
import MemberAccessFields from '@/components/members/MemberAccessFields.vue';
import MemberCredentials from '@/components/members/MemberCredentials.vue';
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
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store as storeAccount } from '@/routes/app/members/accounts';
import type {
    MemberCredentials as Credentials,
    WorkspaceOption,
} from '@/types/members';

const props = defineProps<{
    workspaces: WorkspaceOption[];
    currentWorkspaceId: string;
}>();

const open = defineModel<boolean>('open', { default: false });

const http = useHttp<
    {
        name: string;
        email: string;
        workspace_ids: string[];
        is_admin: boolean;
        requires_approval: boolean;
    },
    Credentials
>({
    name: '',
    email: '',
    workspace_ids: [props.currentWorkspaceId],
    is_admin: false,
    requires_approval: false,
});

/** Set once the account exists: the dialog then shows its sign-in details. */
const credentials = ref<Credentials | null>(null);

const hasManyWorkspaces = computed(() => props.workspaces.length > 1);

const workspaceError = computed((): string | undefined => {
    const errors = http.errors as Record<string, string | undefined>;

    if (errors.workspace_ids) {
        return errors.workspace_ids;
    }

    return errors['workspace_ids.0'];
});

const accessError = computed((): string | undefined => {
    if (http.errors.is_admin) {
        return http.errors.is_admin;
    }

    return http.errors.requires_approval;
});

const isPicked = (id: string): boolean => http.workspace_ids.includes(id);

const toggleWorkspace = (id: string): void => {
    if (!isPicked(id)) {
        http.workspace_ids = [...http.workspace_ids, id];

        return;
    }

    // Keep at least one workspace picked.
    if (http.workspace_ids.length === 1) {
        return;
    }

    http.workspace_ids = http.workspace_ids.filter(
        (workspaceId) => workspaceId !== id,
    );
};

const submit = (): void => {
    void http.post(storeAccount.url(), {
        onSuccess: (response) => {
            credentials.value = response;
            router.reload({ only: ['members'] });
        },
    });
};

const closeDialog = (): void => {
    open.value = false;
};

/** A closed dialog starts over, so the password is never shown twice. */
watch(open, (isOpen) => {
    if (isOpen) {
        return;
    }

    credentials.value = null;
    http.resetAndClearErrors();
    http.workspace_ids = [props.currentWorkspaceId];
});
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            class="sm:max-w-lg"
            data-testid="create-member-account-dialog"
        >
            <template v-if="credentials">
                <DialogHeader>
                    <DialogTitle>{{
                        $t('settings.members.credentials.created_title')
                    }}</DialogTitle>
                    <DialogDescription class="sr-only">
                        {{ $t('settings.members.credentials.shown_once') }}
                    </DialogDescription>
                </DialogHeader>
                <MemberCredentials :credentials="credentials" />
                <DialogFooter>
                    <Button
                        type="button"
                        data-testid="member-credentials-done"
                        @click="closeDialog"
                    >
                        {{ $t('settings.members.credentials.done') }}
                    </Button>
                </DialogFooter>
            </template>

            <template v-else>
                <DialogHeader>
                    <DialogTitle>{{
                        $t('settings.members.create_account.title')
                    }}</DialogTitle>
                    <DialogDescription>
                        {{ $t('settings.members.create_account.description') }}
                    </DialogDescription>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submit">
                    <div class="grid gap-2">
                        <Label for="create-account-name">{{
                            $t('settings.members.create_account.name')
                        }}</Label>
                        <Input
                            id="create-account-name"
                            v-model="http.name"
                            autocomplete="off"
                            data-testid="create-account-name"
                            :placeholder="
                                $t(
                                    'settings.members.create_account.name_placeholder',
                                )
                            "
                        />
                        <InputError :message="http.errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="create-account-email">{{
                            $t('settings.members.invite.email')
                        }}</Label>
                        <Input
                            id="create-account-email"
                            v-model="http.email"
                            type="email"
                            autocomplete="off"
                            data-testid="create-account-email"
                            :placeholder="
                                $t('settings.members.invite.email_placeholder')
                            "
                        />
                        <InputError :message="http.errors.email" />
                    </div>

                    <div
                        v-if="hasManyWorkspaces"
                        class="grid gap-2"
                        data-testid="create-account-workspaces"
                    >
                        <Label>{{ $t('sidebar.workspaces') }}</Label>
                        <div class="flex flex-col gap-2">
                            <Label
                                v-for="workspace in workspaces"
                                :key="workspace.id"
                                class="flex items-center gap-2 font-normal"
                            >
                                <Checkbox
                                    :model-value="isPicked(workspace.id)"
                                    :data-testid="`create-account-workspace-${workspace.id}`"
                                    @update:model-value="
                                        toggleWorkspace(workspace.id)
                                    "
                                />
                                <span class="truncate">{{
                                    workspace.name
                                }}</span>
                            </Label>
                        </div>
                        <InputError :message="workspaceError" />
                    </div>

                    <MemberAccessFields
                        v-model:is-admin="http.is_admin"
                        v-model:requires-approval="http.requires_approval"
                    />
                    <InputError :message="accessError" />

                    <DialogFooter>
                        <Button
                            variant="ghost"
                            type="button"
                            data-testid="create-account-cancel"
                            @click="closeDialog"
                        >
                            {{ $t('settings.members.cancel') }}
                        </Button>
                        <Button
                            type="submit"
                            :loading="http.processing"
                            data-testid="create-account-submit"
                        >
                            {{ $t('settings.members.create_account.submit') }}
                        </Button>
                    </DialogFooter>
                </form>
            </template>
        </DialogContent>
    </Dialog>
</template>
