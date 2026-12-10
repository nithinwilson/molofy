<template>
  <div class="p-3 border-bottom border-dashed">
    <h5 class="mb-3 fw-bold">Sidenav Color</h5>
    <BRow class="g-3">
      <BCol cols="4" v-for="option in sidenavColorOptions" :key="option.value">
        <div class="form-check sidebar-setting card-radio">
          <input class="form-check-input" type="radio" name="data-menu-color" :id="`layout-sidenav-color-${option.value}`" :value="option.value" :checked="layout.sidenavColor === option.value" @change="() => updateLayout({ sidenavColor: option.value })" />
          <label class="form-check-label p-0 w-100" :for="`layout-sidenav-color-${option.value}`">
            <img :src="option.image" alt="layout-img" class="img-fluid" />
          </label>
        </div>
        <h5 class="fs-sm text-center text-muted mt-2 mb-0">{{ toPascalCase(option.value) }}</h5>
      </BCol>
    </BRow>
  </div>
</template>

<script setup lang="ts">
import { storeToRefs } from 'pinia'
import type { CustomizationOptionType } from '@/theme/layouts/components/customizer/index.vue'
import { useLayout } from '@/theme/stores/layout'
import { toPascalCase } from '@/theme/utils/helpers'

import darkImg from '/images/layouts/sidenav-color-dark.png'
import lightImg from '/images/layouts/sidenav-color-light.png'

import grayImg from '/images/layouts/sidenav-color-gray.png'

const sidenavColorOptions: CustomizationOptionType[] = [
  { value: 'light', image: lightImg },
  { value: 'dark', image: darkImg },
  { value: 'gray', image: grayImg },
]

const layoutStore = useLayout()

const { layout } = storeToRefs(layoutStore)
const { updateLayout } = layoutStore
</script>
