<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StatusBadge from '@/components/StatusBadge.vue';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as boatTypesIndex } from '@/routes/boat-types';

defineProps<{
    boatTypes: Array<{
        id: number;
        name: string;
        cancellation_time: number;
        active: boolean;
    }>;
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
            { key: 'cancellation_time', label: 'Cancellation (hours)' },
            { key: 'active', label: 'Active' },
        ]"
        :rows="boatTypes"
    >
        <template #cell-active="{ value }">
            <StatusBadge
                :status="value ? 'active' : 'inactive'"
                :label="value ? 'Yes' : 'No'"
            />
        </template>
    </DataTable>
</template>
