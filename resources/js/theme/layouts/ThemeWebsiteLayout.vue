<script setup lang="ts">
import WebsiteFooter from '@/theme/layouts/components/website-footer/index.vue';
import WebsiteHeader from '@/theme/layouts/components/website-header/index.vue';
</script>

<template>
    <div class="site-shell">
        <WebsiteHeader />

        <main class="page-main">
            <slot />
        </main>

        <WebsiteFooter />
    </div>
</template>
