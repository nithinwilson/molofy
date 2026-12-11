<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { BButton, BCard, BCol, BContainer, BRow } from 'bootstrap-vue-next';
import { useTranslations } from '@/composables/useTranslations';
import AuthLogo from '@/theme/components/AuthLogo.vue';
import InputError from '@/theme/components/InputError.vue';
import PasswordInput from '@/theme/components/PasswordInput.vue';
import { currentYear, META_DATA } from '@/theme/config/constants';
import PasskeyVerify from '@/theme/features/PasskeyVerify.vue';
import { store } from '@/routes/password/confirm';
import { confirm, confirmOptions } from '@/routes/passkey';

const { t } = useTranslations();

const passkeyRoutes = {
    options: confirmOptions(),
    submit: confirm(),
};
</script>

<template>
    <Head :title="t('Confirm password')" />

    <div class="auth-box overflow-hidden d-flex align-items-center">
        <BContainer>
            <BRow class="justify-content-center">
                <BCol cols="12" sm="8" md="6" xxl="4">
                    <div class="auth-brand text-center mb-4">
                        <AuthLogo />
                        <h4 class="fw-bold mt-3">
                            {{ t('Confirm password') }}
                        </h4>
                        <p class="text-muted w-lg-75 mx-auto">
                            {{
                                t(
                                    'This is a secure area. Please confirm your password to continue.',
                                )
                            }}
                        </p>
                    </div>

                    <BCard no-body class="rounded-4 p-4">
                        <PasskeyVerify
                            :routes="passkeyRoutes"
                            :label="t('Confirm with a passkey')"
                            :separator="t('Or confirm with password')"
                        />

                        <Form
                            v-bind="store.form()"
                            #default="{ errors, processing }"
                        >
                            <label for="password" class="form-label">
                                {{ t('Password') }}
                                <span class="text-danger">*</span>
                            </label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                v-focus
                                autocomplete="current-password"
                            />
                            <InputError :message="errors.password" />

                            <div class="d-grid mt-3">
                                <BButton
                                    type="submit"
                                    variant="primary"
                                    class="fw-semibold py-2"
                                    :disabled="processing"
                                >
                                    {{ t('Confirm') }}
                                </BButton>
                            </div>
                        </Form>
                    </BCard>

                    <p class="text-center text-muted mt-4 mb-0">
                        © {{ currentYear }} {{ META_DATA.name }}
                    </p>
                </BCol>
            </BRow>
        </BContainer>
    </div>
</template>
