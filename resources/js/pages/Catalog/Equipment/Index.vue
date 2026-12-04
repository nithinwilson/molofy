<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as equipmentRoute } from '@/routes/equipment';

defineProps<{
    equipment: Array<{ id: number; name: string }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Equipment',
                href: equipmentRoute(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Equipment" />

    <DataTable
        title="Equipment"
        description="Onboard equipment catalog"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
        ]"
        :rows="equipment"
    />
</template>
