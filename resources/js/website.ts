import { createInertiaApp } from '@inertiajs/vue3';
import ThemeWebsiteLayout from '@/theme/layouts/ThemeWebsiteLayout.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: () => ThemeWebsiteLayout,
    progress: {
        color: '#4B5563',
    },
});
