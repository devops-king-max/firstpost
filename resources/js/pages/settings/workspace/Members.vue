<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { IconPlus, IconUserPlus } from '@tabler/icons-vue';
import { ref } from 'vue';

import CreateMemberAccountDialog from '@/components/members/CreateMemberAccountDialog.vue';
import UsersTab from '@/components/settings/UsersTab.vue';
import { Button } from '@/components/ui/button';
import { useWorkspaceAbilities } from '@/composables/useWorkspaceAbilities';
import SettingsLayout from '@/layouts/SettingsLayout.vue';
import type {
    WorkspaceInvitation,
    WorkspaceMember,
    WorkspaceOption,
} from '@/types/members';

defineProps<{
    workspace: { id: string; name: string };
    owner: { id: string | null; name: string | null; email: string | null };
    members: WorkspaceMember[];
    invites: WorkspaceInvitation[];
    workspaces: WorkspaceOption[];
}>();

const { canManageTeam } = useWorkspaceAbilities();
const inviteOpen = ref(false);

const createAccountOpen = ref(false);

const openInviteDialog = (): void => {
    inviteOpen.value = true;
};

const openCreateAccountDialog = (): void => {
    createAccountOpen.value = true;
};
</script>

<template>
    <Head :title="$t('settings.members.title')" />

    <SettingsLayout
        :title="$t('settings.members.title')"
        :description="$t('settings.workspace.members_description')"
    >
        <template v-if="canManageTeam" #actions>
            <Button
                variant="outline"
                data-testid="create-member-account-button"
                @click="openCreateAccountDialog"
            >
                <IconUserPlus class="size-4" />
                {{ $t('settings.members.create_account.button') }}
            </Button>
            <Button
                data-testid="invite-member-button"
                @click="openInviteDialog"
            >
                <IconPlus class="size-4" />
                {{ $t('settings.members.invite.submit') }}
            </Button>
        </template>

        <UsersTab
            v-model:invite-open="inviteOpen"
            :members="members"
            :invitations="invites"
            :workspaces="workspaces"
            :current-workspace-id="workspace.id"
            :owner-id="owner.id"
        />

        <CreateMemberAccountDialog
            v-if="canManageTeam"
            v-model:open="createAccountOpen"
            :workspaces="workspaces"
            :current-workspace-id="workspace.id"
        />
    </SettingsLayout>
</template>
