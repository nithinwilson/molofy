<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AboutSection from '@/website/home/AboutSection.vue';
import ContactSection from '@/website/home/ContactSection.vue';
import FeaturedBoatsSection from '@/website/home/FeaturedBoatsSection.vue';
import GallerySection from '@/website/home/GallerySection.vue';
import HeroSection from '@/website/home/HeroSection.vue';
import TrustStrip from '@/website/home/TrustStrip.vue';
import WhySection from '@/website/home/WhySection.vue';
</script>

<template>
    <div>
        <Head title="Find your experience on the water" />

        <HeroSection />
        <TrustStrip />
        <AboutSection />
        <FeaturedBoatsSection />
        <GallerySection />
        <WhySection />
        <ContactSection />
    </div>
</template>
