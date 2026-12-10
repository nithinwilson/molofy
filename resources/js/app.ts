import { createInertiaApp } from '@inertiajs/vue3';
import '@/theme/theme.scss';
import { initializeFlashToast } from '@/lib/flashToast';
import ThemeAppLayout from '@/theme/layouts/ThemeAppLayout.vue';
import ThemeAuthLayout from '@/theme/layouts/ThemeAuthLayout.vue';
import ThemeSettingsLayout from '@/theme/layouts/ThemeSettingsLayout.vue';
import ThemeWebsiteLayout from '@/theme/layouts/ThemeWebsiteLayout.vue';
import { setupThemeApp } from '@/theme/bootstrap';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name.startsWith('website/'):
                return ThemeWebsiteLayout;
            case name.startsWith('auth/'):
                return ThemeAuthLayout;
            case name.startsWith('settings/'):
                return [ThemeAppLayout, ThemeSettingsLayout];
            default:
                return ThemeAppLayout;
        }
    },
    withApp: (app) => {
        setupThemeApp(app);
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});

initializeFlashToast();
