<template>
  <div class="wrapper">
    <Topbar />

    <MobileMenu v-if="isMobile || layout.sidenavSize === 'offcanvas'" />
    <HorizontalNav v-else />

    <div class="content-page">
      <BContainer fluid>
        <slot />
      </BContainer>
      <Footer />
    </div>

    <Customizer />
  </div>
</template>

<script setup lang="ts">
import Customizer from '@/theme/layouts/components/customizer/index.vue'
import Footer from '@/theme/layouts/components/footer/index.vue'
import HorizontalNav from '@/theme/layouts/components/horizontal-nav/index.vue'
import MobileMenu from '@/theme/layouts/components/mobile-menu/index.vue'
import Topbar from '@/theme/layouts/components/topbar/index.vue'

import { storeToRefs } from 'pinia'
import { useMobile } from '@/theme/composables/useMobile'
import { useLayout } from '@/theme/stores/layout'

const { isMobile } = useMobile()
const layoutStore = useLayout()
const { layout } = storeToRefs(layoutStore)
</script>
