<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as tripsIndex } from '@/routes/trips';

type TripPrice = {
    passenger_category: string | null;
    season: string | null;
    price: string;
};

defineProps<{
    trips: Array<{
        id: number;
        title: string;
        subtitle: string | null;
        boat: string | null;
        trip_type: string;
        duration_label: string;
        languages_onboard: string[];
        departure_location: string | null;
        meeting_point: string;
        departures_count: number;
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
        description="Trips with departure location, departures, season prices and operators"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-16' },
            { key: 'title', label: 'Title' },
            { key: 'boat', label: 'Boat' },
            { key: 'trip_type', label: 'Type' },
            { key: 'duration_label', label: 'Duration' },
            { key: 'departure_location', label: 'Departure Location' },
            { key: 'meeting_point', label: 'Meeting Point' },
            { key: 'languages_onboard', label: 'Languages' },
            { key: 'departures_count', label: 'Departures' },
            { key: 'prices', label: 'Prices' },
            { key: 'operators', label: 'Operators' },
        ]"
        :rows="trips"
    >
        <template #cell-languages_onboard="{ value }">
            {{ Array.isArray(value) ? value.join(', ') : '—' }}
        </template>
        <template #cell-prices="{ value }">
            <div
                v-if="Array.isArray(value) && value.length"
                class="space-y-0.5"
            >
                <div
                    v-for="(price, index) in value as TripPrice[]"
                    :key="index"
                    class="whitespace-nowrap"
                >
                    {{ price.season }} · {{ price.passenger_category }}:
                    {{ price.price }}
                </div>
            </div>
            <span v-else>—</span>
        </template>
        <template #cell-operators="{ value }">
            {{ Array.isArray(value) && value.length ? value.join(', ') : '—' }}
        </template>
    </DataTable>
</template>
