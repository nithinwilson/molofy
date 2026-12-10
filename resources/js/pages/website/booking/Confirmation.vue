<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { home } from '@/routes';
import { index as boatsIndex } from '@/routes/boats';
</script>

<template>
    <div class="container py-4">
        <Head title="Booking confirmed" />

        <h1>Booking confirmed</h1>

        <div class="d-flex gap-2 mt-3">
            <Link :href="home()" class="btn btn-outline-secondary"
                >Back to home</Link
            >
            <Link :href="boatsIndex()" class="btn btn-warning"
                >Book another experience</Link
            >
        </div>
    </div>
</template>
