<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

import type { PasswordRequirement } from '@/components/auth/PasswordRequirements.vue';
import PasswordRequirements from '@/components/auth/PasswordRequirements.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { logout } from '@/routes';
import { update } from '@/routes/password/change';

defineProps<{
    email: string;
    passwordRequirements: PasswordRequirement[];
}>();

const password = ref('');
</script>

<template>
    <AuthLayout
        :title="$t('auth.change_password.title')"
        :description="$t('auth.change_password.description')"
    >
        <Head :title="$t('auth.change_password.page_title')" />

        <Form
            v-bind="update.form()"
            :reset-on-success="['password', 'password_confirmation']"
            v-slot="{ errors, processing }"
            class="flex flex-col gap-4 rounded-lg border border-border bg-card p-5 shadow-xs sm:p-6"
        >
            <div class="grid gap-2">
                <Label for="change-password-email">{{
                    $t('auth.change_password.email')
                }}</Label>
                <Input
                    id="change-password-email"
                    type="email"
                    autocomplete="username"
                    :model-value="email"
                    class="bg-muted text-muted-foreground"
                    readonly
                />
            </div>

            <div class="grid gap-2">
                <Label for="password">{{
                    $t('auth.change_password.password')
                }}</Label>
                <Input
                    id="password"
                    v-model="password"
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    autofocus
                    data-testid="change-password-password"
                    :placeholder="$t('auth.change_password.password')"
                />
                <PasswordRequirements
                    :password="password"
                    :requirements="passwordRequirements"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">{{
                    $t('auth.change_password.confirm_password')
                }}</Label>
                <Input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    data-testid="change-password-confirmation"
                    :placeholder="$t('auth.change_password.confirm_password')"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="w-full"
                :loading="processing"
                data-testid="change-password-submit"
            >
                {{ $t('auth.change_password.submit') }}
            </Button>

            <Link
                :href="logout()"
                as="button"
                class="text-sm text-muted-foreground underline-offset-4 hover:underline"
                data-testid="change-password-logout"
            >
                {{ $t('auth.change_password.sign_out') }}
            </Link>
        </Form>
    </AuthLayout>
</template>
