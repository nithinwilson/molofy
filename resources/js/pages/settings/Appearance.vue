<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { BButton, BCard, BCardBody, BCardHeader } from 'bootstrap-vue-next';
import { useAppearance } from '@/composables/useAppearance';
import { useTranslations } from '@/composables/useTranslations';
import LanguageSwitcher from '@/theme/components/LanguageSwitcher.vue';
import type { Appearance } from '@/types';

const { t } = useTranslations();
const { appearance, updateAppearance } = useAppearance();

const options: { value: Appearance; label: string }[] = [
    { value: 'light', label: 'Light' },
    { value: 'dark', label: 'Dark' },
    { value: 'system', label: 'System' },
];
</script>

<template>
    <Head :title="t('Appearance settings')" />

    <BCard no-body class="rounded-4 mb-4">
        <BCardHeader class="border-0">
            <h4 class="card-title mb-1">{{ t('Appearance') }}</h4>
            <p class="text-muted mb-0 fs-sm">
                {{ t('Update the appearance settings for your account') }}
            </p>
        </BCardHeader>
        <BCardBody>
            <div class="d-flex flex-wrap gap-2">
                <BButton
                    v-for="option in options"
                    :key="option.value"
                    :variant="
                        appearance === option.value
                            ? 'primary'
                            : 'outline-primary'
                    "
                    @click="updateAppearance(option.value)"
                >
                    {{ t(option.label) }}
                </BButton>
            </div>
        </BCardBody>
    </BCard>

    <BCard no-body class="rounded-4">
        <BCardHeader class="border-0">
            <h4 class="card-title mb-1">{{ t('Language') }}</h4>
            <p class="text-muted mb-0 fs-sm">
                {{ t('Choose your preferred language') }}
            </p>
        </BCardHeader>
        <BCardBody>
            <LanguageSwitcher />
        </BCardBody>
    </BCard>
</template>
