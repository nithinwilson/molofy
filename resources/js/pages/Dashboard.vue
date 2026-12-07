<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { BCard, BCardBody, BCol, BRow } from 'bootstrap-vue-next';
import { computed } from 'vue';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
import StatCard, {
    type StatItem,
} from '@/theme/components/StatCard.vue';

const page = usePage();
const userName = computed(() => page.props.auth?.user?.name ?? 'there');

const stats: StatItem[] = [
    {
        title: 'Sessions',
        display: '1',
        icon: 'pulse-line',
        bgClass: 'text-bg-primary',
        change: 'Active',
        changeType: 'up',
        note: 'Current device',
    },
    {
        title: 'Security',
        display: '2FA',
        icon: 'shield-check-line',
        bgClass: 'text-bg-success',
        change: 'Review',
        changeType: 'up',
        note: 'In account settings',
    },
    {
        title: 'Profile',
        display: '100%',
        icon: 'user-line',
        bgClass: 'text-bg-info',
        change: 'Complete',
        changeType: 'up',
        note: 'Keep details up to date',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <PageBreadcrumb title="Dashboard" subtitle="Welcome" />

    <BCard no-body class="rounded-4 mb-4">
        <BCardBody>
            <h4 class="mb-1">Hello, {{ userName }}</h4>
            <p class="text-muted mb-0">
                Welcome to your dashboard. Use the sidebar to manage your account.
            </p>
        </BCardBody>
    </BCard>

    <BRow class="g-3">
        <BCol
            v-for="(item, index) in stats"
            :key="index"
            xl="4"
            md="6"
        >
            <StatCard :item="item" />
        </BCol>
    </BRow>
</template>