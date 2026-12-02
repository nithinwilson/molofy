<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/data-table/DataTable.vue';
import { index as categoriesIndex } from '@/routes/categories';

defineProps<{
    categories: Array<{ id: number; name: string }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Categories',
                href: categoriesIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Categories" />

    <DataTable
        title="Categories"
        description="Boat listing categories"
        :columns="[
            { key: 'id', label: 'ID', class: 'w-20' },
            { key: 'name', label: 'Name' },
        ]"
        :rows="categories"
    />
</template>
