<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { checkout, visitorInformation } from '@/routes/booking';
</script>

<template>
    <div class="container py-4">
        <Head title="Booking summary" />

        <h1>Booking summary</h1>

        <div class="d-flex gap-2 mt-3">
            <Link :href="visitorInformation()" class="btn btn-outline-secondary"
                >Back</Link
            >
            <Link :href="checkout()" class="btn btn-warning">Continue</Link>
        </div>
    </div>
</template>
