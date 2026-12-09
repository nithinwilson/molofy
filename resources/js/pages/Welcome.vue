<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { BButton, BCol, BContainer, BRow } from 'bootstrap-vue-next';
import AuthLogo from '@/theme/components/AuthLogo.vue';
import LanguageSwitcher from '@/theme/components/LanguageSwitcher.vue';
import { useTranslations } from '@/composables/useTranslations';
import { dashboard, login } from '@/routes';

const { t } = useTranslations();
</script>

<template>
    <Head :title="t('Welcome')" />

    <BContainer>
        <BRow class="justify-content-center">
            <BCol cols="12" lg="8">
                <div
                    class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 w-100"
                >
                    <AuthLogo />
                    <div class="d-flex align-items-center gap-2">
                        <LanguageSwitcher />
                        <Link v-if="$page.props.auth.user" :href="dashboard()">
                            <BButton variant="primary">
                                {{ t('Dashboard') }}
                            </BButton>
                        </Link>
                        <Link v-else :href="login()">
                            <BButton variant="primary">
                                {{ t('Log in') }}
                            </BButton>
                        </Link>
                    </div>
                </div>

                <div class="text-center py-5">
                    <h1 class="display-6 fw-bold mb-3">
                        {{ t('Welcome') }}
                    </h1>
                    <p class="text-muted lead mb-4">
                        {{ t('A clean starting point for your application.') }}
                    </p>
                    <Link v-if="!$page.props.auth.user" :href="login()">
                        <BButton
                            variant="primary"
                            size="lg"
                            class="fw-semibold"
                        >
                            {{ t('Get started') }}
                        </BButton>
                    </Link>
                </div>
            </BCol>
        </BRow>
    </BContainer>
</template>
