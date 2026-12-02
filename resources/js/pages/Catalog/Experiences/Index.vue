<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as experiencesIndex } from '@/routes/experiences';

defineProps<{
    experiences: Array<{ id: number; name: string }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Experiences',
                href: experiencesIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Experiences" />

    <DataTable
        title="Experiences"
        description="Available experiences on board"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
        ]"
        :rows="experiences"
    />
</template>
