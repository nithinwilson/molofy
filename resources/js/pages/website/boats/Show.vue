<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index as boatsIndex } from '@/routes/boats';
import { create as bookingCreate } from '@/routes/booking';
import type { WebsiteBoatShowPageProps } from '@/types';

defineProps<WebsiteBoatShowPageProps>();
</script>

<template>
    <div class="container py-4">
        <Head :title="experience.title" />

        <h1>{{ experience.title }}</h1>

        <p>{{ experience.short_description }}</p>
        <p>{{ experience.description }}</p>
        <p>
            Duration: {{ experience.duration_minutes }} min
            <template v-if="experience.price_from !== null">
                - From {{ experience.price_from }} EUR
            </template>
        </p>

        <div class="d-flex gap-2 mt-3">
            <Link :href="boatsIndex()" class="btn btn-outline-secondary"
                >Back</Link
            >
            <Link :href="bookingCreate()" class="btn btn-warning"
                >Book now</Link
            >
        </div>
    </div>
</template>
