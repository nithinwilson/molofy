<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StatusBadge from '@/components/StatusBadge.vue';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as boatsIndex } from '@/routes/boats';

defineProps<{
    boats: Array<{
        id: number;
        name: string;
        description: string | null;
        capacity: number;
        languages_onboard: string[];
        pets_allowed: boolean;
        provider: string | null;
        boat_type: string | null;
        experiences: string[];
        equipment: string[];
        status: boolean;
    }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Boats',
                href: boatsIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Boats" />

    <DataTable
        title="Boats"
        description="Boat listings"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-16' },
            { key: 'name', label: 'Name' },
            { key: 'provider', label: 'Provider' },
            { key: 'boat_type', label: 'Type' },
            { key: 'capacity', label: 'Capacity' },
            { key: 'experiences', label: 'Experiences' },
            { key: 'equipment', label: 'Equipment' },
            { key: 'languages_onboard', label: 'Languages' },
            { key: 'pets_allowed', label: 'Pets' },
            { key: 'status', label: 'Active' },
        ]"
        :rows="boats"
    >
        <template #cell-experiences="{ value }">
            {{ Array.isArray(value) && value.length ? value.join(', ') : '—' }}
        </template>
        <template #cell-equipment="{ value }">
            {{ Array.isArray(value) && value.length ? value.join(', ') : '—' }}
        </template>
        <template #cell-languages_onboard="{ value }">
            {{ Array.isArray(value) ? value.join(', ') : '—' }}
        </template>
        <template #cell-pets_allowed="{ value }">
            {{ value ? 'Yes' : 'No' }}
        </template>
        <template #cell-status="{ value }">
            <StatusBadge
                :status="value ? 'active' : 'inactive'"
                :label="value ? 'Yes' : 'No'"
            />
        </template>
    </DataTable>
</template>
