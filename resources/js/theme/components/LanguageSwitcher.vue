<script setup lang="ts">
import { BButton, BDropdown, BDropdownItem } from 'bootstrap-vue-next';
import { useTranslations } from '@/composables/useTranslations';
import Icon from '@/theme/components/wrappers/Icon.vue';

const { locale, locales, setLocale, t } = useTranslations();
</script>

<template>
    <BDropdown variant="light" toggle-class="d-flex align-items-center gap-1">
        <template #button-content>
            <Icon icon="global-line" />
            <span class="d-none d-sm-inline">{{ t('Language') }}</span>
        </template>
        <BDropdownItem
            v-for="item in locales"
            :key="item.code"
            :active="locale === item.code"
            @click="setLocale(item.code)"
        >
            {{ item.name }}
        </BDropdownItem>
    </BDropdown>
</template>