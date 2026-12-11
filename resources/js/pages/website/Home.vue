<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AboutSection from '@/components/website/home/AboutSection.vue';
import ContactSection from '@/components/website/home/ContactSection.vue';
import FeaturedBoatsSection from '@/components/website/home/FeaturedBoatsSection.vue';
import GallerySection from '@/components/website/home/GallerySection.vue';
import HeroSection from '@/components/website/home/HeroSection.vue';
import TrustStrip from '@/components/website/home/TrustStrip.vue';
import WhySection from '@/components/website/home/WhySection.vue';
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
