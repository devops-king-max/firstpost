<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { IconMailForward } from '@tabler/icons-vue';
import { computed, watch } from 'vue';

import ChannelAvatar from '@/components/ChannelAvatar.vue';
import InputError from '@/components/InputError.vue';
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
import { store as storeApproval } from '@/routes/app/create/ideas/approval';
import { settings as workspaceSettings } from '@/routes/app/workspace';
import type {
    IdeaApprovalChannel,
    IdeaApprovalContext,
    IdeaCard,
} from '@/types/idea';

const props = defineProps<{
    card: IdeaCard | null;
    approval: IdeaApprovalContext;
    listReload: { only: string[]; reset: string[] };
}>();

const open = defineModel<boolean>('open', { default: false });

const scheduled = computed(() =>
    props.approval.channels.filter((channel) => channel.has_schedule),
);

const form = useForm({
    channel_ids: [] as string[],
});

watch(open, (value) => {
    if (value) {
        form.clearErrors();
        form.channel_ids =
            scheduled.value.length === 1 ? [scheduled.value[0].id] : [];
    }
});

const toggle = (channel: IdeaApprovalChannel, checked: boolean): void => {
    form.channel_ids = checked
        ? [...form.channel_ids, channel.id]
        : form.channel_ids.filter((id) => id !== channel.id);
};

const errorText = computed(
    () =>
        form.errors.channel_ids ??
        Object.entries(form.errors).find(([key]) =>
            key.startsWith('channel_ids.'),
        )?.[1] ??
        (form.errors as Record<string, string>).approver ??
        (form.errors as Record<string, string>).idea,
);

const submit = (): void => {
    if (!props.card || form.channel_ids.length === 0 || form.processing) {
        return;
    }

    form.post(storeApproval.url(props.card.id), {
        preserveScroll: true,
        preserveState: true,
        only: [...props.listReload.only, 'flash'],
        reset: props.listReload.reset,
        onSuccess: () => {
            open.value = false;
        },
    });
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent class="sm:max-w-md" data-testid="idea-approval-dialog">
            <DialogHeader>
                <DialogTitle>{{
                    $t('create.ideas.approval.dialog_title')
                }}</DialogTitle>
                <DialogDescription v-if="approval.approver_email">
                    {{
                        $t('create.ideas.approval.dialog_description', {
                            email: approval.approver_email,
                        })
                    }}
                </DialogDescription>
            </DialogHeader>

            <div
                v-if="!approval.approver_email"
                class="flex flex-col items-start gap-3 text-sm"
            >
                <p class="text-muted-foreground">
                    {{ $t('create.ideas.approval.no_approver') }}
                </p>
                <Button as-child variant="outline" size="sm">
                    <Link :href="workspaceSettings.url()">
                        {{ $t('create.ideas.approval.open_settings') }}
                    </Link>
                </Button>
            </div>

            <div v-else class="flex flex-col gap-2">
                <p class="text-sm font-emphasis">
                    {{ $t('create.ideas.approval.channels') }}
                </p>
                <p
                    v-if="approval.channels.length === 0"
                    class="text-sm text-muted-foreground"
                >
                    {{ $t('create.ideas.approval.no_channels') }}
                </p>
                <label
                    v-for="channel in approval.channels"
                    :key="channel.id"
                    class="flex items-center gap-3 rounded-md border px-3 py-2"
                    :class="
                        channel.has_schedule
                            ? 'cursor-pointer hover:bg-accent'
                            : 'opacity-60'
                    "
                    :data-testid="`idea-approval-channel-${channel.id}`"
                >
                    <Checkbox
                        :model-value="form.channel_ids.includes(channel.id)"
                        :disabled="!channel.has_schedule"
                        @update:model-value="
                            (value) => toggle(channel, value === true)
                        "
                    />
                    <ChannelAvatar
                        :platform="channel.platform"
                        :src="channel.avatar_url"
                        :name="channel.name"
                        :size="28"
                    />
                    <span class="flex min-w-0 flex-col">
                        <span class="truncate text-sm">{{ channel.name }}</span>
                        <span class="text-xs text-muted-foreground">
                            {{ channel.platform_label }}
                            <template v-if="!channel.has_schedule">
                                · {{ $t('create.ideas.approval.no_schedule') }}
                            </template>
                        </span>
                    </span>
                </label>
                <InputError :message="errorText" />
            </div>

            <DialogFooter>
                <Button variant="ghost" @click="open = false">
                    {{ $t('create.ideas.cancel') }}
                </Button>
                <Button
                    v-if="approval.approver_email"
                    data-testid="idea-approval-submit"
                    :disabled="form.channel_ids.length === 0 || form.processing"
                    @click="submit"
                >
                    <IconMailForward class="size-4" />
                    {{ $t('create.ideas.approval.submit') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
