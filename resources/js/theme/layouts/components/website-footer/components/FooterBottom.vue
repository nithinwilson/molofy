<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { privacy, terms } from '@/routes/legal';
</script>

<template>
    <div class="container footer-bottom">
        <p>&copy; 2026 MOLOFY. All rights reserved.</p>
        <p class="footer-legal">
            <Link :href="terms()" class="link-btn">Terms</Link>
            <Link :href="privacy()" class="link-btn">Privacy policy</Link>
        </p>
    </div>
</template>
