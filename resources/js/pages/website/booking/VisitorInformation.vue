<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { create, summary } from '@/routes/booking';
</script>

<template>
    <div class="container py-4">
        <Head title="Visitor information" />

        <h1>Visitor information</h1>

        <div class="d-flex gap-2 mt-3">
            <Link :href="create()" class="btn btn-outline-secondary">Back</Link>
            <Link :href="summary()" class="btn btn-warning">Continue</Link>
        </div>
    </div>
</template>
