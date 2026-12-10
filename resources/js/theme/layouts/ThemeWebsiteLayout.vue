<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { about, contact, gallery, home } from '@/routes';
import { index as boats } from '@/routes/boats';
import { create as booking } from '@/routes/booking';
import { privacy, terms } from '@/routes/legal';

const page = usePage();
const path = computed<string>(() => page.url.split(/[?#]/)[0]);

const menu = [
    { label: 'Home', href: home.url(), exact: true },
    { label: 'Our boats', href: boats.url(), exact: false },
    { label: 'About us', href: about.url(), exact: true },
    { label: 'Gallery', href: gallery.url(), exact: true },
    { label: 'Contact', href: contact.url(), exact: true },
    { label: 'Book now', href: booking.url(), exact: false },
];

/**
 * Check whether a menu item matches the current page.
 */
const isActive = (item: (typeof menu)[number]): boolean =>
    item.exact
        ? path.value === item.href
        : path.value === item.href || path.value.startsWith(`${item.href}/`);
</script>

<template>
    <div class="d-flex flex-column min-vh-100">
        <header class="border-bottom">
            <nav class="container d-flex flex-wrap align-items-center gap-3 py-3">
                <Link :href="home()" class="fw-bold fs-4 text-decoration-none">
                    MOLOFY
                </Link>
                <ul class="nav flex-wrap">
                    <li v-for="item in menu" :key="item.href" class="nav-item">
                        <Link
                            :href="item.href"
                            class="nav-link"
                            :class="{ active: isActive(item) }"
                        >
                            {{ item.label }}
                        </Link>
                    </li>
                </ul>
            </nav>
        </header>

        <main class="flex-grow-1">
            <slot />
        </main>

        <footer class="border-top py-3">
            <nav class="container d-flex flex-wrap gap-3">
                <Link v-for="item in menu" :key="item.href" :href="item.href">
                    {{ item.label }}
                </Link>
                <Link :href="terms()">Terms and conditions</Link>
                <Link :href="privacy()">Privacy policy</Link>
            </nav>
        </footer>
    </div>
</template>
