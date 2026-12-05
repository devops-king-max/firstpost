<script setup lang="ts">
import { Form } from '@inertiajs/vue3';

import WorkspaceController from '@/actions/App/Http/Controllers/App/WorkspaceController';
import PhotoUpload from '@/components/PhotoUpload.vue';
import DeleteWorkspace from '@/components/settings/DeleteWorkspace.vue';
import SettingsField from '@/components/settings/SettingsField.vue';
import SettingsSection from '@/components/settings/SettingsSection.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { useWorkspaceAbilities } from '@/composables/useWorkspaceAbilities';
import { deleteLogo, uploadLogo } from '@/routes/app/workspace';

interface Workspace {
    id: string;
    name: string;
    has_logo: boolean;
    logo_url: string | null;
    idea_approver_email: string | null;
    require_boss_approval?: boolean | null;
    writing_guide: string | null;
}

defineProps<{
    workspace: Workspace;
    isOnlyWorkspace: boolean;
    otherMemberCount: number;
}>();

const { canManageBilling } = useWorkspaceAbilities();
</script>

<template>
    <div class="flex flex-col gap-10">
        <SettingsSection
            :title="$t('settings.workspace.logo_heading')"
            :description="$t('settings.workspace.logo_description')"
        >
            <PhotoUpload
                :photo-url="workspace.logo_url"
                :has-photo="workspace.has_logo"
                :name="workspace.name"
                :upload-url="uploadLogo().url"
                :delete-url="deleteLogo().url"
                size="sm"
            />
        </SettingsSection>

        <Separator />

        <SettingsSection
            :title="$t('settings.workspace.heading')"
            :description="$t('settings.workspace.description')"
        >
            <Form
                v-bind="WorkspaceController.updateSettings.form()"
                v-slot="{ errors, processing }"
                class="flex flex-col gap-6"
            >
                <SettingsField
                    :label="$t('settings.workspace.name')"
                    for="name"
                    :error="errors.name"
                >
                    <Input
                        id="name"
                        name="name"
                        :default-value="workspace.name"
                        :placeholder="$t('settings.workspace.name_placeholder')"
                    />
                </SettingsField>

                <SettingsField
                    :label="$t('settings.workspace.approver_email')"
                    for="idea_approver_email"
                    :hint="$t('settings.workspace.approval_description')"
                    :error="errors.idea_approver_email"
                >
                    <Input
                        id="idea_approver_email"
                        name="idea_approver_email"
                        type="email"
                        :default-value="workspace.idea_approver_email ?? ''"
                        :placeholder="
                            $t('settings.workspace.approver_email_placeholder')
                        "
                        data-testid="workspace-approver-email"
                    />
                </SettingsField>

                <label
                    class="flex items-start gap-3 rounded-lg border border-border-strong p-4"
                    :class="{ 'opacity-60': !workspace.idea_approver_email }"
                >
                    <input type="hidden" name="require_boss_approval" value="0" />
                    <input
                        type="checkbox"
                        name="require_boss_approval"
                        value="1"
                        class="mt-1 size-4"
                        :checked="workspace.require_boss_approval !== false"
                        data-testid="workspace-require-boss-approval"
                    />
                    <span class="flex flex-col gap-1">
                        <span class="text-sm font-medium">
                            {{ $t('boss_approval.settings.toggle') }}
                        </span>
                        <span class="text-sm text-muted-foreground">
                            {{
                                workspace.idea_approver_email
                                    ? $t('boss_approval.settings.hint')
                                    : $t('boss_approval.settings.needs_email')
                            }}
                        </span>
                    </span>
                </label>

                <SettingsField
                    :label="$t('settings.workspace.writing_guide')"
                    for="writing_guide"
                    :hint="$t('settings.workspace.writing_guide_description')"
                    :error="errors.writing_guide"
                >
                    <Textarea
                        id="writing_guide"
                        name="writing_guide"
                        rows="10"
                        maxlength="20000"
                        :default-value="workspace.writing_guide ?? ''"
                        :placeholder="
                            $t('settings.workspace.writing_guide_placeholder')
                        "
                        class="font-mono text-sm"
                        data-testid="workspace-writing-guide"
                    />
                </SettingsField>

                <Button :disabled="processing" class="self-start">
                    {{ $t('settings.workspace.save') }}
                </Button>
            </Form>
        </SettingsSection>

        <template v-if="canManageBilling">
            <Separator />

            <DeleteWorkspace
                :workspace="workspace"
                :is-only-workspace="isOnlyWorkspace"
                :other-member-count="otherMemberCount"
            />
        </template>
    </div>
</template>
