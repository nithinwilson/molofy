<script setup lang="ts" generic="T extends object">
import { BCardFooter, BSpinner, BTable } from 'bootstrap-vue-next';
import { Fragment, useSlots } from 'vue';
import type { VNode } from 'vue';
import { useTranslations } from '@/composables/useTranslations';
import TablePagination from '@/theme/components/TablePagination.vue';

type Field = {
    key: string;
    label: string;
    thClass?: string;
    tdClass?: string;
    sortable: boolean;
};

defineProps<{
    paginator?: {
        data: T[];
        current_page: number;
        per_page: number;
        total: number;
    };
    label: string;
}>();

const emit = defineEmits<{ pageChange: [page: number] }>();

const slots = useSlots();
const { t } = useTranslations();

/**
 * Build the table fields from the <th data-col-name> tags.
 */
const toFields = (nodes: VNode[] = []): Field[] =>
    nodes.flatMap((node) => {
        // v-for wraps its items in a fragment
        if (node.type === Fragment) {
            return toFields(node.children as VNode[]);
        }

        const key = node.props?.['data-col-name'];

        if (!key) {
            return [];
        }

        return [
            {
                key: String(key),
                label: String(node.children ?? '').trim(),
                thClass: node.props?.class,
                tdClass: node.props?.class,
                sortable: false,
            },
        ];
    });

/**
 * Names of the custom cell slots passed by the page.
 */
const cellSlots = () =>
    Object.keys(slots).filter((name) =>
        name.startsWith('cell('),
    ) as `cell(${string})`[];
</script>

<template>
    <div
        v-if="!paginator"
        class="d-flex justify-content-center align-items-center py-5"
    >
        <BSpinner variant="primary" />
    </div>

    <template v-else>
        <BTable
            show-empty
            :empty-text="t('Nothing found.')"
            :fields="toFields(slots.default?.()) as never"
            :items="paginator.data"
            responsive
            class="table-custom table-centered table-select w-100 mb-0"
            thead-class="bg-light align-middle bg-opacity-25 thead-sm"
            hover
        >
            <template #head()="data">
                <span class="text-uppercase fs-xxs">{{ data.label }}</span>
            </template>

            <template
                v-for="name in cellSlots()"
                :key="name"
                #[name]="slotProps"
            >
                <slot :name="name" v-bind="slotProps" />
            </template>
        </BTable>

        <BCardFooter class="border-0">
            <TablePagination
                :current-page="paginator.current_page"
                :per-page="paginator.per_page"
                :total-items="paginator.total"
                :label="label"
                @update:current-page="
                    (page: number) => emit('pageChange', page)
                "
            />
        </BCardFooter>
    </template>
</template>
