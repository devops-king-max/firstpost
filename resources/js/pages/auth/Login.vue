<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { IconEye, IconEyeOff } from '@tabler/icons-vue';
import { computed, ref } from 'vue';

import LoginMascot from '@/components/auth/LoginMascot.vue';
import SocialLogin from '@/components/auth/SocialLogin.vue';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { useGuestLocale } from '@/composables/useGuestLocale';
import { usePageErrors } from '@/composables/usePageErrors';
import AuthBase from '@/layouts/AuthLayout.vue';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

const props = defineProps<{
    status?: string;
    email?: string | null;
    /** Only from the test account's link, which opens this page filled in. */
    password?: string | null;
    invite?: string | null;
    canRegister?: boolean;
}>();

const { chosen } = useGuestLocale();

const showPassword = ref(false);

const togglePasswordVisibility = (): void => {
    showPassword.value = !showPassword.value;
};

const pageErrors = usePageErrors();

/** Signup is closed on a self-hosted install unless its operator opens it. */
const canRegister = computed(() => Boolean(props.canRegister));

/** Keep a workspace invite attached when the visitor signs up instead. */
const registerHref = computed(() =>
    props.invite ? register({ query: { invite: props.invite } }) : register(),
);
</script>

<template>
    <AuthBase :title="$t('auth.login.title')" :status="status">
        <Head :title="$t('auth.login.page_title')" />
        <LoginMascot />

        <div
            class="flex flex-col gap-6 rounded-lg border border-border bg-card p-5 shadow-xs sm:p-6"
            data-mascot="card"
        >
            <Form
                v-bind="store.form()"
                :reset-on-success="['password']"
                v-slot="{ errors, processing }"
                class="flex flex-col gap-4"
            >
                <input type="hidden" name="locale" :value="chosen ?? ''" />

                <input
                    v-if="invite"
                    type="hidden"
                    name="invite"
                    :value="invite"
                />

                <div class="grid gap-2">
                    <Label for="email">{{ $t('auth.login.email') }}</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        data-testid="login-email"
                        autofocus
                        :tabindex="1"
                        autocomplete="email"
                        placeholder="email@example.com"
                        :default-value="email ?? ''"
                    />
                    <InputError :message="errors.email || pageErrors.email" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <Label for="password">{{
                            $t('auth.login.password')
                        }}</Label>
                        <TextLink
                            :href="request()"
                            class="text-sm"
                            :tabindex="5"
                        >
                            {{ $t('auth.login.forgot_password') }}
                        </TextLink>
                    </div>
                    <div class="relative">
                        <Input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            data-testid="login-password"
                            :tabindex="2"
                            autocomplete="current-password"
                            :placeholder="$t('auth.login.password')"
                            :default-value="password ?? ''"
                            class="pe-8"
                        />
                        <div
                            class="absolute inset-y-0 end-0 flex items-center pe-2"
                        >
                            <TooltipProvider>
                                <Tooltip>
                                    <TooltipTrigger as-child>
                                        <button
                                            type="button"
                                            :tabindex="-1"
                                            class="cursor-pointer text-muted-foreground hover:text-foreground"
                                            data-testid="login-password-toggle"
                                            @click="togglePasswordVisibility"
                                        >
                                            <IconEyeOff
                                                v-if="showPassword"
                                                class="size-4"
                                            />
                                            <IconEye v-else class="size-4" />
                                        </button>
                                    </TooltipTrigger>
                                    <TooltipContent>
                                        <p>
                                            {{
                                                showPassword
                                                    ? $t(
                                                          'auth.login.hide_password',
                                                      )
                                                    : $t(
                                                          'auth.login.show_password',
                                                      )
                                            }}
                                        </p>
                                    </TooltipContent>
                                </Tooltip>
                            </TooltipProvider>
                        </div>
                    </div>
                    <InputError :message="errors.password" />
                </div>

                <Label for="remember">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>{{ $t('auth.login.remember_me') }}</span>
                </Label>

                <Button
                    type="submit"
                    data-testid="login-submit"
                    class="w-full"
                    :tabindex="4"
                    :loading="processing"
                    data-test="login-button"
                >
                    {{ $t('auth.login.submit') }}
                </Button>
            </Form>

            <SocialLogin
                mode="login"
                divider-position="above"
                :invite="invite"
            />

            <Button
                v-if="canRegister"
                as-child
                variant="outline"
                class="w-full bg-card"
            >
                <Link
                    :href="registerHref"
                    :tabindex="5"
                    data-testid="login-sign-up"
                >
                    {{ $t('auth.login.sign_up') }}
                </Link>
            </Button>
        </div>
    </AuthBase>
</template>
