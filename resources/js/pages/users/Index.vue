<script setup lang="ts">
import { Deferred, Head, Link, usePage } from '@inertiajs/vue3';
import { BButton, BCard, BCardHeader, BFormInput } from 'bootstrap-vue-next';
import UserController from '@/actions/App/Modules/User/Http/Controllers/UserController';
import { useInitials } from '@/composables/useInitials';
import { useTranslations } from '@/composables/useTranslations';
import { useUserFilters } from '@/composables/users/useUserFilters';
import DataTable from '@/theme/components/DataTable.vue';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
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
</script>

<template>
    <div>

        <Head :title="t('Users')" />
        <PageBreadcrumb :title="t('Users')" :subtitle="t('Administration')" />

        <BCard no-body>
            <BCardHeader class="border-light justify-content-between">
                <div class="d-flex gap-2">
                    <div class="app-search">
                        <BFormInput v-model="searchQuery" type="text" :placeholder="t('Search users...')" />
                        <Icon icon="search-line" class="app-search-icon text-muted" />
                    </div>

                    <Link v-if="can('Users Create')" :href="UserController.create.url()"
                        class="btn btn-secondary rounded-circle btn-icon" :title="t('Create user')">
                        <Icon icon="add-line" class="fs-lg" />
                    </Link>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="me-2 fw-semibold">{{ t('Filter By:') }}</span>

                    <div class="app-search">
                        <select v-model="statusFilter" class="form-select form-control my-1 my-md-0">
                            <option value="">{{ t('Status') }}</option>
                            <option value="1">{{ t('Active') }}</option>
                            <option value="0">{{ t('Inactive') }}</option>
                        </select>
                        <Icon icon="shield-check-line" class="app-search-icon text-muted" />
                    </div>

                    <div>
                        <select v-model="perPage" class="form-select form-control my-1 my-md-0">
                            <option :value="5">5</option>
                            <option :value="8">8</option>
                            <option :value="10">10</option>
                            <option :value="15">15</option>
                            <option :value="20">20</option>
                        </select>
                    </div>
                </div>
            </BCardHeader>

            <Deferred data="users">
                <template #fallback>
                    <DataTable :label="t('users')" />
                </template>

                <DataTable :paginator="users" :label="t('users')" @page-change="onPageChange">
                    <th data-col-name="name">{{ t('Name') }}</th>
                    <th data-col-name="email">{{ t('Email') }}</th>
                    <th data-col-name="phone">{{ t('Phone') }}</th>
                    <th data-col-name="status">{{ t('Status') }}</th>
                    <th data-col-name="action">{{ t('Actions') }}</th>

                    <template #cell(name)="{ item }">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-secondary text-white fw-bold rounded-circle">
                                    {{ getInitials(item.name) }}
                                </span>
                            </div>
                            <div>
                                <h5 class="text-nowrap fs-base mb-0 lh-base">
                                    <Link v-if="can('Users Edit')" :href="UserController.edit.url(item.id)"
                                        class="link-reset">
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

                    <template #cell(phone)="{ item }">
                        {{ item.phone || '—' }}
                    </template>

                    <template #cell(status)="{ item }">
                        <span class="badge badge-label" :class="item.is_active
                                ? 'bg-success-subtle text-success'
                                : 'bg-danger-subtle text-danger'
                            ">
                            {{ item.is_active ? t('Active') : t('Inactive') }}
                        </span>
                    </template>

                    <template #cell(action)="{ item }">
                        <div v-if="can('Users Edit')" class="d-flex align-items-center justify-content-center gap-1">
                            <Link :href="UserController.edit.url(item.id)"
                                class="btn btn-light btn-icon btn-sm rounded-circle" :title="t('Edit')">
                                <Icon icon="edit-box-line" class="fs-lg" />
                            </Link>
                            <BButton variant="light" class="btn-icon btn-sm rounded-circle" :title="t('Delete')"
                                @click="destroyUser(item)">
                                <Icon icon="delete-bin-line" class="fs-lg" />
                            </BButton>
                        </div>
                        <span v-else class="text-muted">—</span>
                    </template>
                </DataTable>
            </Deferred>
        </BCard>
    </div>
</template>
