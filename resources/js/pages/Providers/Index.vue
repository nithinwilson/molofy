<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as providersIndex } from '@/routes/providers';

defineProps<{
    providers: Array<{ id: number; name: string }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Providers',
                href: providersIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Providers" />

    <DataTable
        title="Providers"
        description="Boat service providers"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
        ]"
        :rows="providers"
    />
</template>
