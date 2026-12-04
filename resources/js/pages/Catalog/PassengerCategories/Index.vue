<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as passengerCategoriesIndex } from '@/routes/passenger-categories';

defineProps<{
    passengerCategories: Array<{
        id: number;
        name: string;
        from_age: number;
        to_age: number | null;
    }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Passenger Categories',
                href: passengerCategoriesIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Passenger Categories" />

    <DataTable
        title="Passenger Categories"
        description="Adult, child, and other passenger types"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
            { key: 'from_age', label: 'From Age' },
            { key: 'to_age', label: 'To Age' },
        ]"
        :rows="passengerCategories"
    >
        <template #cell-to_age="{ value }">
            {{ value ?? 'No limit' }}
        </template>
    </DataTable>
</template>
