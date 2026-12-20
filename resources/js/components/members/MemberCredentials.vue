<script setup lang="ts">
import { IconCopy } from '@tabler/icons-vue';
import { computed } from 'vue';

import TransSlots from '@/components/TransSlots.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { copyToClipboard } from '@/lib/utils';
import { login } from '@/routes';
import type { MemberCredentials } from '@/types/members';

const props = defineProps<{
    credentials: MemberCredentials;
}>();

const loginUrl = computed(() =>
    new URL(login.url(), window.location.origin).toString(),
);

const copyEmail = (): void => {
    void copyToClipboard(props.credentials.email);
};

const copyPassword = (): void => {
    void copyToClipboard(props.credentials.password);
};

const copyLoginUrl = (): void => {
    void copyToClipboard(loginUrl.value);
};
</script>

<template>
    <div class="flex flex-col gap-4" data-testid="member-credentials">
        <p class="text-sm text-muted-foreground">
            <TransSlots
                :message="$t('settings.members.credentials.description')"
            >
                <template #name>
                    <strong class="text-foreground">{{
                        credentials.name
                    }}</strong>
                </template>
            </TransSlots>
        </p>

        <div class="grid gap-2">
            <Label for="member-credentials-login-url">{{
                $t('settings.members.credentials.login_url')
            }}</Label>
            <div class="flex gap-2">
                <Input
                    id="member-credentials-login-url"
                    :model-value="loginUrl"
                    readonly
                />
                <Button
                    type="button"
                    variant="outline"
                    size="icon"
                    :aria-label="$t('common.actions.copy')"
                    @click="copyLoginUrl"
                >
                    <IconCopy class="size-4" />
                </Button>
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="member-credentials-email">{{
                $t('settings.members.credentials.email')
            }}</Label>
            <div class="flex gap-2">
                <Input
                    id="member-credentials-email"
                    :model-value="credentials.email"
                    readonly
                    data-testid="member-credentials-email"
                />
                <Button
                    type="button"
                    variant="outline"
                    size="icon"
                    :aria-label="$t('common.actions.copy')"
                    @click="copyEmail"
                >
                    <IconCopy class="size-4" />
                </Button>
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="member-credentials-password">{{
                $t('settings.members.credentials.password')
            }}</Label>
            <div class="flex gap-2">
                <Input
                    id="member-credentials-password"
                    :model-value="credentials.password"
                    readonly
                    class="font-mono"
                    data-testid="member-credentials-password"
                />
                <Button
                    type="button"
                    variant="outline"
                    size="icon"
                    :aria-label="$t('common.actions.copy')"
                    data-testid="member-credentials-copy-password"
                    @click="copyPassword"
                >
                    <IconCopy class="size-4" />
                </Button>
            </div>
        </div>

        <p class="text-xs text-muted-foreground">
            {{ $t('settings.members.credentials.shown_once') }}
        </p>
    </div>
</template>
