<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { BCard, BCardBody, BCardFooter, BCardHeader } from 'bootstrap-vue-next';
import { computed, ref } from 'vue';
import { useProviderFilters } from '@/composables/providers/useProviderFilters';
import { useProviderRenewal } from '@/composables/providers/useProviderRenewal';
import { useTranslations } from '@/composables/useTranslations';
import BoatEditModal from '@/pages/providers/partials/BoatEditModal.vue';
import ProviderCard from '@/pages/providers/partials/ProviderCard.vue';
import ProviderViewModal from '@/pages/providers/partials/ProviderViewModal.vue';
import FilterBar from '@/theme/components/FilterBar.vue';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
import PerPageSelect from '@/theme/components/PerPageSelect.vue';
import TablePagination from '@/theme/components/TablePagination.vue';
import type { FilterField } from '@/types/filter';
import type {
    ProviderBoat,
    ProviderIndexPageProps,
    ProviderListItem,
} from '@/types/provider';

defineProps<ProviderIndexPageProps>();

const page = usePage();
const { t } = useTranslations();
const { filters, perPage, onPageChange, refresh } = useProviderFilters();
const { renewingId, renew } = useProviderRenewal(refresh);

const SKELETON_CARDS = 3;

const filterFields = computed<FilterField[]>(() => [
    {
        type: 'search',
        key: 'search',
        label: t('Search'),
        placeholder: t('Search operator, code, contact or email...'),
        cols: { sm: 12, md: 6, lg: 5 },
    },
]);

const viewOpen = ref(false);
const viewProvider = ref<ProviderListItem | null>(null);
const editOpen = ref(false);
const editProvider = ref<ProviderListItem | null>(null);
const editBoat = ref<ProviderBoat | null>(null);

/**
 * Check whether the authenticated user has the given permission.
 */
const can = (permission: string): boolean =>
    page.props.auth.permissions.includes(permission);

/**
 * Open the read-only operator details modal.
 */
const openView = (provider: ProviderListItem): void => {
    viewProvider.value = provider;
    viewOpen.value = true;
};

/**
 * Open the boat experiences edit modal.
 */
const openEdit = (provider: ProviderListItem, boat: ProviderBoat): void => {
    editProvider.value = provider;
    editBoat.value = boat;
    editOpen.value = true;
};
</script>

<template>
    <div>
        <Head :title="t('Operator / Provider')" />
        <PageBreadcrumb
            :title="t('Operator / Provider')"
            :subtitle="
                t(
                    'View operator details and manage private boarding scan access data.',
                )
            "
            :parent="t('Administration')"
        />

        <FilterBar v-model="filters" :fields="filterFields" />

        <BCard no-body>
            <BCardHeader
                class="border-light d-flex align-items-center justify-content-between gap-2"
            >
                <PerPageSelect v-model="perPage" />
            </BCardHeader>

            <BCardBody>
                <template v-if="providers">
                    <ProviderCard
                        v-for="provider in providers.data"
                        :key="provider.id"
                        :provider="provider"
                        :can-edit-boats="can('Boats Edit')"
                        :can-renew="can('Providers Edit')"
                        :renewing="renewingId === provider.id"
                        @view="openView"
                        @edit-boat="openEdit"
                        @renew="renew($event.id)"
                    />
                    <p
                        v-if="providers.data.length === 0"
                        class="text-muted text-center mb-0 py-4"
                    >
                        {{ t('No operators found.') }}
                    </p>
                </template>
                <template v-else>
                    <div
                        v-for="n in SKELETON_CARDS"
                        :key="n"
                        class="border rounded-3 p-3 mb-3 placeholder-glow"
                    >
                        <span class="placeholder col-4 mb-3"></span>
                        <span class="placeholder col-12 py-4 mb-2"></span>
                        <span class="placeholder col-12 py-3"></span>
                    </div>
                </template>
            </BCardBody>

            <BCardFooter v-if="providers" class="border-light">
                <TablePagination
                    :current-page="providers.current_page"
                    :per-page="providers.per_page"
                    :total-items="providers.total"
                    :label="t('operators')"
                    @update:current-page="onPageChange"
                />
            </BCardFooter>
        </BCard>

        <ProviderViewModal v-model="viewOpen" :provider="viewProvider" />
        <BoatEditModal
            v-model="editOpen"
            :provider="editProvider"
            :boat="editBoat"
            @saved="refresh"
        />
    </div>
</template>
