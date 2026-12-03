<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StatusBadge from '@/components/StatusBadge.vue';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as tripsIndex } from '@/routes/trips';

type TripPrice = {
    passenger_category: string | null;
    price: string;
};

defineProps<{
    trips: Array<{
        id: number;
        name: string;
        description: string | null;
        boat: string | null;
        from_date: string;
        to_date: string;
        from_time: string;
        to_time: string;
        capacity: number;
        status: string;
        canceled_date: string | null;
        notes: string | null;
        operators: string[];
        prices: TripPrice[];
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
        description="Scheduled trips with dates, times, capacity, prices and operators"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-16' },
            { key: 'name', label: 'Name' },
            { key: 'boat', label: 'Boat' },
            { key: 'from_date', label: 'From Date' },
            { key: 'to_date', label: 'To Date' },
            { key: 'from_time', label: 'From Time' },
            { key: 'to_time', label: 'To Time' },
            { key: 'capacity', label: 'Capacity' },
            { key: 'prices', label: 'Prices' },
            { key: 'operators', label: 'Operators' },
            { key: 'status', label: 'Status' },
            { key: 'canceled_date', label: 'Canceled' },
            { key: 'notes', label: 'Notes' },
        ]"
        :rows="trips"
    >
        <template #cell-prices="{ value }">
            <div
                v-if="Array.isArray(value) && value.length"
                class="space-y-0.5"
            >
                <div
                    v-for="price in value as TripPrice[]"
                    :key="String(price.passenger_category)"
                    class="whitespace-nowrap"
                >
                    {{ price.passenger_category }}: {{ price.price }}
                </div>
            </div>
            <span v-else>—</span>
        </template>
        <template #cell-operators="{ value }">
            {{ Array.isArray(value) && value.length ? value.join(', ') : '—' }}
        </template>
        <template #cell-status="{ value }">
            <StatusBadge :status="String(value)" />
        </template>
    </DataTable>
</template>
