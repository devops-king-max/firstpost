<script setup lang="ts">
import { Form, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

import InputError from '@/components/InputError.vue';
import MemberAccessFields from '@/components/members/MemberAccessFields.vue';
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
import { filled } from '@/lib/helpers';
import { type WorkspaceOption } from '@/types/members';

import { store as storeInvite } from '@/routes/app/invites';

const props = withDefaults(
    defineProps<{
        workspaces?: WorkspaceOption[];
        currentWorkspaceId?: string;
    }>(),
    {
        workspaces: () => [],
        currentWorkspaceId: '',
    },
);

const page = usePage();

const open = defineModel<boolean>('open', { default: false });

/** The members page sends the workspaces this user may invite to; every other
 * opener falls back to the shared list. */
const workspaceOptions = computed<WorkspaceOption[]>(() => {
    if (props.workspaces.length > 0) {
        return props.workspaces;
    }

    return page.props.auth.workspaces.map((workspace) => ({
        id: workspace.id,
        name: workspace.name,
    }));
});

const activeWorkspaceId = computed<string>(() => {
    if (filled(props.currentWorkspaceId)) {
        return props.currentWorkspaceId;
    }

    if (!page.props.auth.currentWorkspace) {
        return '';
    }

    return page.props.auth.currentWorkspace.id;
});

const closeDialog = (): void => {
    open.value = false;
};

const isAdmin = ref(false);
const requiresApproval = ref(false);

/** One invite can cover several workspaces; the one you invite from is picked. */
const selectedWorkspaceIds = ref<string[]>([activeWorkspaceId.value]);

const toggleWorkspace = (id: string): void => {
    if (selectedWorkspaceIds.value.includes(id)) {
        // Keep at least one workspace selected.
        if (selectedWorkspaceIds.value.length === 1) {
            return;
        }

        selectedWorkspaceIds.value = selectedWorkspaceIds.value.filter(
            (workspaceId) => workspaceId !== id,
        );

        return;
    }

    selectedWorkspaceIds.value = [...selectedWorkspaceIds.value, id];
};

const onSuccess = (): void => {
    isAdmin.value = false;
    requiresApproval.value = false;
    selectedWorkspaceIds.value = [activeWorkspaceId.value];
    open.value = false;
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent class="sm:max-w-lg" data-testid="invite-member-dialog">
            <DialogHeader>
                <DialogTitle>{{
                    $t('settings.members.invite.title')
                }}</DialogTitle>
                <DialogDescription>
                    {{ $t('settings.members.invite.description') }}
                </DialogDescription>
            </DialogHeader>
            <Form
                v-bind="storeInvite.form()"
                class="space-y-4"
                v-slot="{ errors, processing }"
                @success="onSuccess"
            >
                <div class="grid gap-2">
                    <Label for="invite-email">{{
                        $t('settings.members.invite.email')
                    }}</Label>
                    <Input
                        id="invite-email"
                        name="email"
                        type="email"
                        data-testid="invite-email"
                        :placeholder="
                            $t('settings.members.invite.email_placeholder')
                        "
                    />
                    <InputError :message="errors.email" />
                </div>

                <div
                    v-if="workspaceOptions.length > 1"
                    class="grid gap-2"
                    data-testid="invite-workspaces"
                >
                    <Label>{{ $t('sidebar.workspaces') }}</Label>
                    <div class="flex flex-col gap-2">
                        <Label
                            v-for="workspace in workspaceOptions"
                            :key="workspace.id"
                            class="flex items-center gap-2 font-normal"
                        >
                            <Checkbox
                                :model-value="
                                    selectedWorkspaceIds.includes(workspace.id)
                                "
                                :data-testid="`invite-workspace-${workspace.id}`"
                                @update:model-value="
                                    toggleWorkspace(workspace.id)
                                "
                            />
                            <span class="truncate">{{ workspace.name }}</span>
                        </Label>
                    </div>
                    <InputError
                        :message="
                            errors.workspace_ids ?? errors['workspace_ids.0']
                        "
                    />
                </div>

                <input
                    v-for="workspaceId in selectedWorkspaceIds"
                    :key="`invite-workspace-input-${workspaceId}`"
                    type="hidden"
                    name="workspace_ids[]"
                    :value="workspaceId"
                />

                <MemberAccessFields
                    v-model:is-admin="isAdmin"
                    v-model:requires-approval="requiresApproval"
                />
                <InputError
                    :message="errors.is_admin ?? errors.requires_approval"
                />

                <DialogFooter>
                    <Button
                        variant="ghost"
                        type="button"
                        data-testid="invite-member-cancel"
                        @click="closeDialog"
                    >
                        {{ $t('settings.members.cancel') }}
                    </Button>
                    <Button
                        type="submit"
                        :disabled="processing"
                        data-testid="invite-member-submit"
                    >
                        {{ $t('settings.members.invite.submit') }}
                    </Button>
                </DialogFooter>
            </Form>
        </DialogContent>
    </Dialog>
</template>
