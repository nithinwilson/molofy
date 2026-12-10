import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import UserController from '@/actions/App/Modules/User/Http/Controllers/UserController';
import { useTranslations } from '@/composables/useTranslations';
import { filter as filterUsers } from '@/routes/users';
import type { UserListFilters, UserListItem } from '@/types/user';

/**
 * Manage users index search, status, pagination, and delete visits.
 */
export function useUserFilters(filters: UserListFilters) {
    const { t } = useTranslations();

    const searchQuery = ref(filters.search ?? '');
    const statusFilter = ref(filters.status ?? '');
    const perPage = ref(filters.per_page ?? 10);

    let searchTimeout: ReturnType<typeof setTimeout> | undefined;

    /**
     * Visit the users index with the current filters.
     */
    const visit = (
        overrides: Record<string, string | number | null> = {},
    ): void => {
        const query: Record<string, string | number> = {
            per_page: perPage.value,
            ...overrides,
        };

        if (searchQuery.value) {
            query.search = searchQuery.value;
        } else {
            delete query.search;
        }

        if (statusFilter.value !== '') {
            query.status = statusFilter.value;
        } else {
            delete query.status;
        }

        if (!query.page || query.page === 1) {
            delete query.page;
        }

        router.post(filterUsers.url(), query, {
            only: ['users', 'filters'],
            preserveState: true,
            preserveScroll: true,
            preserveUrl: true,
            replace: true,
        });
    };

    watch(searchQuery, () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => visit({ page: 1 }), 300);
    });

    watch([statusFilter, perPage], () => visit({ page: 1 }));

    /**
     * Change the current users list page.
     */
    const onPageChange = (page: number): void => {
        visit({ page });
    };

    /**
     * Confirm and delete the selected user.
     */
    const destroyUser = (user: UserListItem): void => {
        if (!window.confirm(t('Are you sure you want to delete this user?'))) {
            return;
        }

        router.delete(UserController.destroy.url(user.id), {
            preserveScroll: true,
        });
    };

    return {
        searchQuery,
        statusFilter,
        perPage,
        onPageChange,
        destroyUser,
    };
}