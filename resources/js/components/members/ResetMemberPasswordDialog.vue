<script setup lang="ts">
import { useHttp } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

import MemberCredentials from '@/components/members/MemberCredentials.vue';
import TransSlots from '@/components/TransSlots.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { resetPassword } from '@/routes/app/members/accounts';
import type {
    MemberCredentials as Credentials,
    WorkspaceMember,
} from '@/types/members';

const props = defineProps<{
    member: WorkspaceMember | null;
}>();

const open = defineModel<boolean>('open', { default: false });

const http = useHttp<Record<string, never>, Credentials>({});

/** Set once the new password exists: the dialog then shows it. */
const credentials = ref<Credentials | null>(null);

const confirmReset = (): void => {
    if (!props.member) {
        return;
    }

    void http.post(resetPassword.url(props.member.id), {
        onSuccess: (response) => {
            credentials.value = response;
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
});
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            class="sm:max-w-lg"
            data-testid="reset-member-password-dialog"
        >
            <template v-if="credentials">
                <DialogHeader>
                    <DialogTitle>{{
                        $t('settings.members.credentials.reset_title')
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

            <template v-else-if="member">
                <DialogHeader>
                    <DialogTitle>{{
                        $t('settings.members.reset_password.title')
                    }}</DialogTitle>
                    <DialogDescription>
                        <TransSlots
                            :message="
                                $t(
                                    'settings.members.reset_password.description',
                                )
                            "
                        >
                            <template #name>
                                <strong class="text-foreground">{{
                                    member.name
                                }}</strong>
                            </template>
                        </TransSlots>
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button
                        variant="ghost"
                        type="button"
                        data-testid="reset-member-password-cancel"
                        @click="closeDialog"
                    >
                        {{ $t('settings.members.cancel') }}
                    </Button>
                    <Button
                        type="button"
                        :loading="http.processing"
                        data-testid="reset-member-password-confirm"
                        @click="confirmReset"
                    >
                        {{ $t('settings.members.reset_password.action') }}
                    </Button>
                </DialogFooter>
            </template>
        </DialogContent>
    </Dialog>
</template>
