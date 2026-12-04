<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as locationsIndex } from '@/routes/locations';

defineProps<{
    locations: Array<{
        id: number;
        name: string;
        port_berth: string | null;
        latitude: string;
        longitude: string;
    }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Locations',
                href: locationsIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Locations" />

    <DataTable
        title="Locations"
        description="Boat ports and berths"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
            { key: 'port_berth', label: 'Port / Berth' },
            { key: 'latitude', label: 'Latitude' },
            { key: 'longitude', label: 'Longitude' },
        ]"
        :rows="locations"
    />
</template>
