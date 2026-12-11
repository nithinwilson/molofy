<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import {
    BCard,
    BCardBody,
    BCardFooter,
    BCardHeader,
    BFormInput,
} from 'bootstrap-vue-next';
import { ref } from 'vue';
import { useProviderFilters } from '@/composables/providers/useProviderFilters';
import { useProviderRenewal } from '@/composables/providers/useProviderRenewal';
import { useTranslations } from '@/composables/useTranslations';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
import TablePagination from '@/theme/components/TablePagination.vue';
import Icon from '@/theme/components/wrappers/Icon.vue';
import BoatEditModal from '@/pages/providers/partials/BoatEditModal.vue';
import ProviderCard from '@/pages/providers/partials/ProviderCard.vue';
import ProviderViewModal from '@/pages/providers/partials/ProviderViewModal.vue';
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

const perPageOptions = [5, 10, 15, 20];
const SKELETON_CARDS = 3;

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
        <PageBreadcrumb
            :title="t('Operator / Provider')"
            :subtitle="
                t(
                    'View operator details and manage private boarding scan access data.',
                )
            "
            :parent="t('Administration')"
        />

        <BCard no-body>
            <BCardHeader
                class="border-light d-flex flex-wrap align-items-center justify-content-between gap-2"
            >
                <h5 class="card-title mb-0">{{ t('Operator / Provider') }}</h5>
                <div class="d-flex align-items-center gap-2">
                    <div class="app-search">
                        <BFormInput
                            v-model="filters.search"
                            :debounce="300"
                            type="search"
                            :placeholder="
                                t('Search operator, code, contact or email...')
                            "
                        />
                        <Icon
                            icon="search-line"
                            class="app-search-icon text-muted"
                        />
                    </div>
                    <select
                        v-model="perPage"
                        class="form-select form-control"
                        style="width: 5rem"
                        :aria-label="t('Rows per page')"
                    >
                        <option
                            v-for="size in perPageOptions"
                            :key="size"
                            :value="size"
                        >
                            {{ size }}
                        </option>
                    </select>
                </div>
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
