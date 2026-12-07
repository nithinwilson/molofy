import type { MenuItemType } from '@/theme/types';
import { edit as appearanceEdit } from '@/routes/appearance';
import { dashboard } from '@/routes';
import { edit as profileEdit } from '@/routes/profile';
import { edit as securityEdit } from '@/routes/security';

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
        slug: 'settings-title',
        label: 'Settings',
        isTitle: true,
    },
    {
        slug: 'profile',
        label: 'Profile',
        icon: 'user-line',
        url: profileEdit.url(),
    },
    {
        slug: 'security',
        label: 'Security',
        icon: 'shield-keyhole-line',
        url: securityEdit.url(),
    },
    {
        slug: 'appearance',
        label: 'Appearance',
        icon: 'palette-line',
        url: appearanceEdit.url(),
    },
];