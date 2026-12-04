<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StatusBadge from '@/components/StatusBadge.vue';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as bookingStatusesIndex } from '@/routes/booking-statuses';

defineProps<{
    bookingStatuses: Array<{
        id: number;
        name: string;
        slug: string;
        active: boolean;
    }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Booking Statuses',
                href: bookingStatusesIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Booking Statuses" />

    <DataTable
        title="Booking Statuses"
        description="Lifecycle statuses a booking can move through"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
            { key: 'slug', label: 'Slug' },
            { key: 'active', label: 'Active' },
        ]"
        :rows="bookingStatuses"
    >
        <template #cell-name="{ row, value }">
            <StatusBadge :status="String(row.slug)" :label="String(value)" />
        </template>
        <template #cell-active="{ value }">
            <StatusBadge
                :status="value ? 'active' : 'inactive'"
                :label="value ? 'Yes' : 'No'"
            />
        </template>
    </DataTable>
</template>
