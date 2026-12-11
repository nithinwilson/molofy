<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index as boatsIndex } from '@/routes/boats';
import { visitorInformation } from '@/routes/booking';
</script>

<template>
    <div class="container py-4">
        <Head title="Book an experience" />

        <h1>Book an experience</h1>

        <div class="d-flex gap-2 mt-3">
            <Link :href="boatsIndex()" class="btn btn-outline-secondary"
                >Back</Link
            >
            <Link :href="visitorInformation()" class="btn btn-warning"
                >Continue</Link
            >
        </div>
    </div>
</template>
