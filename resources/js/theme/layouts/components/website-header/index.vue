<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { home } from '@/routes';
import NoticeBar from './components/NoticeBar.vue';
import {
    bookingHref,
    websiteLanguages,
    websiteMenu,
    type WebsiteLanguage,
    type WebsiteMenuItem,
} from './data';

const page = usePage();
const path = computed<string>(() => page.url.split(/[?#]/)[0]);

const langMenu = ref<HTMLElement | null>(null);
const langOpen = ref(false);
const selectedLang = ref<WebsiteLanguage>(websiteLanguages[1]);

/**
 * Check whether a menu item matches the current page.
 */
const isActive = (item: WebsiteMenuItem): boolean =>
    item.exact
        ? path.value === item.href
        : path.value === item.href || path.value.startsWith(`${item.href}/`);

const toggleLangMenu = (): void => {
    langOpen.value = !langOpen.value;
};

const selectLanguage = (language: WebsiteLanguage): void => {
    selectedLang.value = language;
    langOpen.value = false;
};

const onDocumentClick = (event: MouseEvent): void => {
    if (!langMenu.value?.contains(event.target as Node)) {
        langOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', onDocumentClick);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', onDocumentClick);
});
</script>

<template>
    <div class="site-top">
        <NoticeBar />

        <header class="site-header">
            <div class="container header-inner">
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

                <nav class="main-nav" aria-label="Main navigation">
                    <ul class="nav-list">
                        <li v-for="item in websiteMenu" :key="item.href">
                            <Link
                                :href="item.href"
                                class="site-nav-link"
                                :class="{ 'is-active': isActive(item) }"
                                :aria-current="
                                    isActive(item) ? 'page' : undefined
                                "
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>

                    <Link :href="bookingHref" class="btn btn-gold nav-cta">
                        Book now
                        <i class="icon-arrow-right" aria-hidden="true"></i>
                    </Link>
                </nav>

                <div ref="langMenu" class="lang-menu">
                    <button
                        type="button"
                        class="lang-toggle"
                        :aria-expanded="langOpen"
                        aria-controls="langList"
                        :aria-label="`Language: ${selectedLang.label}`"
                        @click.stop="toggleLangMenu"
                    >
                        <i class="icon-globe" aria-hidden="true"></i>
                        <span>{{ selectedLang.code }}</span>
                        <i
                            class="icon-chevron-down lang-caret"
                            aria-hidden="true"
                        ></i>
                    </button>
                    <ul
                        v-show="langOpen"
                        id="langList"
                        class="lang-list"
                        role="listbox"
                    >
                        <li
                            v-for="language in websiteLanguages"
                            :key="language.code"
                        >
                            <button
                                type="button"
                                class="lang-option"
                                :lang="language.lang"
                                :aria-current="
                                    selectedLang.code === language.code
                                        ? 'true'
                                        : undefined
                                "
                                role="option"
                                :aria-selected="
                                    selectedLang.code === language.code
                                "
                                @click="selectLanguage(language)"
                            >
                                <span>{{ language.label }}</span>
                                <i
                                    v-if="selectedLang.code === language.code"
                                    class="icon-check"
                                    aria-hidden="true"
                                ></i>
                                <small v-else>{{ language.code }}</small>
                            </button>
                        </li>
                    </ul>
                </div>

                <button
                    class="nav-toggle"
                    type="button"
                    aria-label="Menu"
                    tabindex="-1"
                >
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </header>
    </div>
</template>
