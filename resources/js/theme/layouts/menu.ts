import type { MenuItemType } from '@/theme/types';
import { dashboard } from '@/routes';
import { index as usersIndex } from '@/routes/users';

export const menuItems: MenuItemType[] = [
    {
        slug: 'main',
        label: 'Main',
        isTitle: true,
    },
    {
        slug: 'dashboard',
        label: 'Dashboard',
        icon: 'dashboard-line',
        url: dashboard.url(),
    },
    {
        slug: 'users',
        label: 'Users',
        icon: 'group-line',
        url: usersIndex.url(),
        permission: 'Users View',
    },
    {
        slug: 'settings-title',
        label: 'Settings',
        isTitle: true,
    },
];
