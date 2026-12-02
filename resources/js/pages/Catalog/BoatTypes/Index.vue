<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as boatTypesIndex } from '@/routes/boat-types';

defineProps<{
    boatTypes: Array<{ id: number; name: string }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Boat Types',
                href: boatTypesIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Boat Types" />

    <DataTable
        title="Boat Types"
        description="Available boat types"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
        ]"
        :rows="boatTypes"
    />
</template>
