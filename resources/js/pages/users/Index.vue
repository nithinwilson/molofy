<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    BButton,
    BCard,
    BCardFooter,
    BCardHeader,
    BFormInput,
    BTable,
} from 'bootstrap-vue-next';
import { computed } from 'vue';
import UserController from '@/actions/App/Modules/User/Http/Controllers/UserController';
import { useInitials } from '@/composables/useInitials';
import { useTranslations } from '@/composables/useTranslations';
import { useUserFilters } from '@/composables/users/useUserFilters';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
import TablePagination from '@/theme/components/TablePagination.vue';
import Icon from '@/theme/components/wrappers/Icon.vue';
import type { UserIndexPageProps } from '@/types/user';

const props = defineProps<UserIndexPageProps>();

const page = usePage();
const { t } = useTranslations();
const { getInitials } = useInitials();
const { searchQuery, statusFilter, perPage, onPageChange, destroyUser } =
    useUserFilters(props.filters);

/**
 * Check whether the authenticated user has the given permission.
 */
const can = (permission: string): boolean =>
    page.props.auth.permissions.includes(permission);

const fields = computed(() => [
    { key: 'name', label: t('Name'), sortable: false },
    { key: 'email', label: t('Email'), sortable: false },
    { key: 'phone', label: t('Phone'), sortable: false },
    { key: 'status', label: t('Status'), sortable: false },
    { key: 'action', label: t('Actions'), sortable: false },
]);
</script>

<template>
    <div>
        <Head :title="t('Users')" />
        <PageBreadcrumb :title="t('Users')" :subtitle="t('Administration')" />

        <BCard no-body>
            <BCardHeader class="border-light justify-content-between">
                <div class="d-flex gap-2">
                    <div class="app-search">
                        <BFormInput
                            v-model="searchQuery"
                            type="text"
                            :placeholder="t('Search users...')"
                        />
                        <Icon
                            icon="search-line"
                            class="app-search-icon text-muted"
                        />
                    </div>

                    <Link
                        v-if="can('Users Create')"
                        :href="UserController.create.url()"
                        class="btn btn-secondary rounded-circle btn-icon"
                        :title="t('Create user')"
                    >
                        <Icon icon="add-line" class="fs-lg" />
                    </Link>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="me-2 fw-semibold">{{ t('Filter By:') }}</span>

                    <div class="app-search">
                        <select
                            v-model="statusFilter"
                            class="form-select form-control my-1 my-md-0"
                        >
                            <option value="">{{ t('Status') }}</option>
                            <option value="1">{{ t('Active') }}</option>
                            <option value="0">{{ t('Inactive') }}</option>
                        </select>
                        <Icon
                            icon="shield-check-line"
                            class="app-search-icon text-muted"
                        />
                    </div>

                    <div>
                        <select
                            v-model="perPage"
                            class="form-select form-control my-1 my-md-0"
                        >
                            <option :value="5">5</option>
                            <option :value="8">8</option>
                            <option :value="10">10</option>
                            <option :value="15">15</option>
                            <option :value="20">20</option>
                        </select>
                    </div>
                </div>
            </BCardHeader>

            <BTable
                show-empty
                :empty-text="t('Nothing found.')"
                :fields="fields"
                :items="users.data"
                responsive
                class="table-custom table-centered table-select w-100 mb-0"
                thead-class="bg-light align-middle bg-opacity-25 thead-sm"
                hover
            >
                <template #head()="data">
                    <span class="text-uppercase fs-xxs">{{ data.label }}</span>
                </template>

                <template #cell(name)="{ item }">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-sm">
                            <span
                                class="avatar-title bg-secondary text-white fw-bold rounded-circle"
                            >
                                {{ getInitials(item.name) }}
                            </span>
                        </div>
                        <div>
                            <h5 class="text-nowrap fs-base mb-0 lh-base">
                                <Link
                                    v-if="can('Users Edit')"
                                    :href="UserController.edit.url(item.id)"
                                    class="link-reset"
                                >
                                    {{ item.name }}
                                </Link>
                                <span v-else>{{ item.name }}</span>
                            </h5>
                            <p class="text-muted fs-xs mb-0">
                                {{ item.email }}
                            </p>
                        </div>
                    </div>
                </template>

                <template #cell(email)="{ item }">
                    {{ item.email }}
                </template>

                <template #cell(phone)="{ item }">
                    {{ item.phone || '—' }}
                </template>

                <template #cell(status)="{ item }">
                    <span
                        class="badge badge-label"
                        :class="
                            item.is_active
                                ? 'bg-success-subtle text-success'
                                : 'bg-danger-subtle text-danger'
                        "
                    >
                        {{ item.is_active ? t('Active') : t('Inactive') }}
                    </span>
                </template>

                <template #cell(action)="{ item }">
                    <div
                        v-if="can('Users Edit')"
                        class="d-flex align-items-center justify-content-center gap-1"
                    >
                        <Link
                            :href="UserController.edit.url(item.id)"
                            class="btn btn-light btn-icon btn-sm rounded-circle"
                            :title="t('Edit')"
                        >
                            <Icon icon="edit-box-line" class="fs-lg" />
                        </Link>
                        <BButton
                            variant="light"
                            class="btn-icon btn-sm rounded-circle"
                            :title="t('Delete')"
                            @click="destroyUser(item)"
                        >
                            <Icon icon="delete-bin-line" class="fs-lg" />
                        </BButton>
                    </div>
                    <span v-else class="text-muted">—</span>
                </template>
            </BTable>

            <BCardFooter class="border-0">
                <TablePagination
                    :current-page="users.current_page"
                    :per-page="users.per_page"
                    :total-items="users.total"
                    :label="t('users')"
                    @update:current-page="onPageChange"
                />
            </BCardFooter>
        </BCard>
    </div>
</template>
