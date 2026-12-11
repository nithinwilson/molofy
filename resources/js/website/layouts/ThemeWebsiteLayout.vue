<script setup lang="ts">
import WebsiteFooter from '@/website/layouts/footer/WebsiteFooter.vue';
import WebsiteHeader from '@/website/layouts/header/WebsiteHeader.vue';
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
