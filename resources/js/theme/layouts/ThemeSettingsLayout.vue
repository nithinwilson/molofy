<template>
    <PageBreadcrumb
        :title="settingsTitle"
        :parent="t('Settings')"
    />

    <BRow>
        <BCol xxl="3" lg="4" class="mb-4">
            <BCard no-body class="rounded-4">
                <div class="list-group list-group-flush">
                    <Link
                        v-for="item in navItems"
                        :key="item.href"
                        :href="item.href"
                        class="list-group-item list-group-item-action d-flex align-items-center gap-2"
                        :class="{
                            active: isActive(item.href),
                        }"
                    >
                        <Icon :icon="item.icon" class="fs-lg" />
                        <span>{{ t(item.label) }}</span>
                    </Link>
                </div>
            </BCard>
        </BCol>
        <BCol xxl="9" lg="8">
            <slot />
        </BCol>
    </BRow>
</template>

<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { BCard, BCol, BRow } from 'bootstrap-vue-next';
import { computed } from 'vue';
import { useTranslations } from '@/composables/useTranslations';
import Icon from '@/theme/components/wrappers/Icon.vue';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
import { edit as appearanceEdit } from '@/routes/appearance';
import { edit as profileEdit } from '@/routes/profile';
import { edit as securityEdit } from '@/routes/security';

const page = usePage();
const { t } = useTranslations();

const settingsTitle = computed(() => {
    const path = page.url.split('?')[0];

    if (path.includes('/settings/security')) {
        return t('Security');
    }

    if (path.includes('/settings/appearance')) {
        return t('Appearance');
    }

    return t('Profile');
});

const navItems = [
    { label: 'Profile', href: profileEdit.url(), icon: 'user-line' },
    { label: 'Security', href: securityEdit.url(), icon: 'shield-keyhole-line' },
    {
        label: 'Appearance',
        href: appearanceEdit.url(),
        icon: 'palette-line',
    },
];

const currentUrl = computed(() => page.url.split('?')[0]);

function isActive(href: string): boolean {
    return currentUrl.value === href || currentUrl.value.startsWith(`${href}/`);
}
</script>