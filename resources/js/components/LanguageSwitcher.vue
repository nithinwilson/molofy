<script setup lang="ts">
import { Languages } from '@lucide/vue';
import { useTranslations } from '@/composables/useTranslations';

const { locale, locales, setLocale } = useTranslations();
</script>

<template>
    <div
        class="inline-flex items-center gap-1 rounded-lg bg-neutral-100 p-1 dark:bg-neutral-800"
    >
        <Languages
            class="mx-2 h-4 w-4 text-neutral-500 dark:text-neutral-400"
        />
        <button
            v-for="item in locales"
            :key="item.code"
            type="button"
            @click="setLocale(item.code)"
            :class="[
                'flex items-center rounded-md px-3.5 py-1.5 text-sm transition-colors',
                locale === item.code
                    ? 'bg-white shadow-xs dark:bg-neutral-700 dark:text-neutral-100'
                    : 'text-neutral-500 hover:bg-neutral-200/60 hover:text-black dark:text-neutral-400 dark:hover:bg-neutral-700/60',
            ]"
        >
            {{ item.name }}
        </button>
    </div>
</template>
