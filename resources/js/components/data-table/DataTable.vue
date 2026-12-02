<script setup lang="ts">
export type DataTableColumn = {
    key: string;
    label: string;
    class?: string;
};

defineProps<{
    title: string;
    description?: string;
    columns: DataTableColumn[];
    rows: Record<string, unknown>[];
    emptyMessage?: string;
}>();
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto p-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight">{{ title }}</h1>
                <p
                    v-if="description"
                    class="text-sm text-muted-foreground"
                >
                    {{ description }}
                </p>
            </div>
            <div v-if="$slots.actions">
                <slot name="actions" />
            </div>
        </div>

        <div
            class="overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <div class="overflow-x-auto">
                <table class="w-full min-w-full text-left text-sm">
                    <thead class="border-b bg-muted/40">
                        <tr>
                            <th
                                v-for="column in columns"
                                :key="column.key"
                                class="px-4 py-3 font-medium text-muted-foreground"
                                :class="column.class"
                            >
                                {{ column.label }}
                            </th>
                            <th
                                v-if="$slots['row-actions']"
                                class="px-4 py-3 text-right font-medium text-muted-foreground"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="rows.length === 0">
                            <td
                                :colspan="
                                    columns.length + ($slots['row-actions'] ? 1 : 0)
                                "
                                class="px-4 py-8 text-center text-muted-foreground"
                            >
                                {{ emptyMessage || 'No records found.' }}
                            </td>
                        </tr>
                        <tr
                            v-for="(row, index) in rows"
                            :key="String(row.id ?? index)"
                            class="border-b last:border-0"
                        >
                            <td
                                v-for="column in columns"
                                :key="column.key"
                                class="px-4 py-3 align-middle"
                                :class="column.class"
                            >
                                <slot
                                    :name="`cell-${column.key}`"
                                    :row="row"
                                    :value="row[column.key]"
                                >
                                    {{ row[column.key] ?? '—' }}
                                </slot>
                            </td>
                            <td
                                v-if="$slots['row-actions']"
                                class="px-4 py-3 text-right align-middle"
                            >
                                <slot
                                    name="row-actions"
                                    :row="row"
                                />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
