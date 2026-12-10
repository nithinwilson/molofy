<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { show } from '@/routes/boats';
import type { WebsiteBoatIndexPageProps } from '@/types';

defineProps<WebsiteBoatIndexPageProps>();
</script>

<template>
    <div class="container py-4">
        <Head title="Our boats" />

        <h1>Our boats</h1>

        <ul>
            <li v-for="experience in experiences" :key="experience.id">
                <Link :href="show(experience.id)">{{ experience.title }}</Link>
                - {{ experience.short_description }}
            </li>
        </ul>
    </div>
</template>
