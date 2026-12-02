<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as tripsIndex } from '@/routes/trips';

defineProps<{
    trips: Array<{
        id: number;
        boat: string | null;
        name: string;
        from_date: string;
        to_date: string;
        from_time: string;
        to_time: string;
        status: string;
    }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Trips',
                href: tripsIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Trips" />

    <DataTable
        title="Trips"
        description="Available tour dates and times"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
            { key: 'boat', label: 'Boat' },
            { key: 'from_date', label: 'From Date' },
            { key: 'to_date', label: 'To Date' },
            { key: 'from_time', label: 'From Time' },
            { key: 'to_time', label: 'To Time' },
            { key: 'status', label: 'Status' },
        ]"
        :rows="trips"
    />
</template>
