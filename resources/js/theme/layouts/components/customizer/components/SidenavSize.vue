<template>
  <div class="p-3 border-bottom border-dashed">
    <h5 class="mb-3 fw-bold">Sidebar Size</h5>
    <BRow class="g-3">
      <BCol cols="4" v-for="option in sidenavSizeOptions" :key="option.value">
        <div class="form-check sidebar-setting card-radio">
          <input class="form-check-input" type="radio" name="data-sidenav-size" :id="`layout-sidenav-size-${option.value}`" :value="option.value" :checked="layout.sidenavSize === option.value" @change="() => updateLayout({ sidenavSize: option.value })" />
          <label class="form-check-label p-0 w-100" :for="`layout-sidenav-size-${option.value}`">
            <img :src="option.image" alt="layout-img" class="img-fluid" />
          </label>
        </div>
        <h5 class="mb-0 text-center text-muted mt-2">{{ toPascalCase(option.value) }}</h5>
      </BCol>
    </BRow>
  </div>
</template>

<script setup lang="ts">
import { storeToRefs } from 'pinia'
import type { CustomizationOptionType } from '@/theme/layouts/components/customizer/index.vue'
import { useLayout } from '@/theme/stores/layout'
import { toPascalCase } from '@/theme/utils/helpers'

import { default as defaultImg, default as onHoverActiveImg } from '/images/layouts/sidenav-size-default.png'

import onHoverImg from '/images/layouts/sidenav-size-on-hover.png'

const sidenavSizeOptions: CustomizationOptionType[] = [
  { value: 'default', image: defaultImg },
  { value: 'on-hover', image: onHoverImg },
  { value: 'on-hover-active', image: onHoverActiveImg },
]

const layoutStore = useLayout()

const { layout } = storeToRefs(layoutStore)
const { updateLayout } = layoutStore
</script>
