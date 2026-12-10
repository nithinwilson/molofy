<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index as boatsIndex } from '@/routes/boats';
import { create as bookingCreate } from '@/routes/booking';
</script>

<template>
    <div class="container py-4">
        <Head title="Find your experience on the water" />

        <h1>Find your experience on the water</h1>

        <div class="d-flex gap-2 mt-3">
            <Link :href="boatsIndex()" class="btn btn-primary">Our boats</Link>
            <Link :href="bookingCreate()" class="btn btn-warning"
                >Book now</Link
            >
        </div>
    </div>
</template>
