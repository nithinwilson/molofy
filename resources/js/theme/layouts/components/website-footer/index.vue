<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';
import {
    bookingHref,
    websiteMenu,
} from '@/theme/layouts/components/website-header/data';
import FooterBottom from './components/FooterBottom.vue';
import {
    footerBlurb,
    footerContact,
    footerExperiences,
    footerSocial,
} from './data';
</script>

<template>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <Link :href="home()" class="brand" aria-label="MOLOFY – Home">
                    <img
                        class="brand-mark"
                        src="/images/logo/molofy-mark.svg"
                        alt=""
                        width="26"
                        height="33"
                    />
                    <span class="brand-name">MOLOFY</span>
                </Link>
                <p>{{ footerBlurb }}</p>
                <ul class="social" aria-label="Social media">
                    <li v-for="item in footerSocial" :key="item.href">
                        <a
                            :href="item.href"
                            target="_blank"
                            rel="noopener noreferrer"
                            :aria-label="item.label"
                        >
                            <i
                                :class="`icon-${item.icon}`"
                                aria-hidden="true"
                            ></i>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Explore</h3>
                <ul>
                    <li v-for="item in websiteMenu" :key="item.href">
                        <Link :href="item.href">{{ item.label }}</Link>
                    </li>
                    <li>
                        <Link :href="bookingHref">Book now</Link>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Experiences</h3>
                <ul>
                    <li
                        v-for="experience in footerExperiences"
                        :key="experience.label"
                    >
                        <Link :href="experience.href">{{
                            experience.label
                        }}</Link>
                    </li>
                </ul>
            </div>

            <div class="footer-col footer-contact">
                <h3>Contact</h3>
                <ul>
                    <li v-for="item in footerContact" :key="item.href">
                        <i
                            :class="`icon-${item.icon}`"
                            aria-hidden="true"
                        ></i>
                        <a :href="item.href">{{ item.label }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <FooterBottom />
    </footer>
</template>
