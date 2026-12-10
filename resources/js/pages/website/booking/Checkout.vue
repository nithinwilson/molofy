<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { confirmation, summary } from '@/routes/booking';
</script>

<template>
    <div class="container py-4">
        <Head title="Checkout" />

        <h1>Checkout</h1>

        <div class="d-flex gap-2 mt-3">
            <Link :href="summary()" class="btn btn-outline-secondary"
                >Back</Link
            >
            <Link :href="confirmation()" class="btn btn-warning"
                >Complete booking</Link
            >
        </div>
    </div>
</template>
