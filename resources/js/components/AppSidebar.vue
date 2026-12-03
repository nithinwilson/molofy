<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    Anchor,
    BookOpen,
    CalendarDays,
    FolderGit2,
    LayoutGrid,
    LifeBuoy,
    MapPin,
    Ship,
    Tag,
    Ticket,
    Users,
    Waves,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as boatTypes } from '@/routes/boat-types';
import { index as boats } from '@/routes/boats';
import { index as bookingStatuses } from '@/routes/booking-statuses';
import { index as bookings } from '@/routes/bookings';
import { index as equipment } from '@/routes/equipment';
import { index as experiences } from '@/routes/experiences';
import { index as locations } from '@/routes/locations';
import { index as passengerCategories } from '@/routes/passenger-categories';
import { index as providers } from '@/routes/providers';
import { index as trips } from '@/routes/trips';
import type { NavGroup, NavItem } from '@/types';

const navGroups: NavGroup[] = [
    {
        title: 'Platform',
        items: [
            {
                title: 'Dashboard',
                href: dashboard(),
                icon: LayoutGrid,
            },
        ],
    },
    {
        title: 'Catalog',
        items: [
            {
                title: 'Boat Types',
                href: boatTypes(),
                icon: Ship,
            },
            {
                title: 'Locations',
                href: locations(),
                icon: MapPin,
            },
            {
                title: 'Experiences',
                href: experiences(),
                icon: Waves,
            },
            {
                title: 'Equipment',
                href: equipment(),
                icon: LifeBuoy,
            },
            {
                title: 'Booking Statuses',
                href: bookingStatuses(),
                icon: Tag,
            },
            {
                title: 'Passenger Categories',
                href: passengerCategories(),
                icon: Users,
            },
        ],
    },
    {
        title: 'Operations',
        items: [
            {
                title: 'Providers',
                href: providers(),
                icon: Anchor,
            },
            {
                title: 'Boats',
                href: boats(),
                icon: Ship,
            },
            {
                title: 'Trips',
                href: trips(),
                icon: CalendarDays,
            },
            {
                title: 'Bookings',
                href: bookings(),
                icon: Ticket,
            },
        ],
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :groups="navGroups" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
