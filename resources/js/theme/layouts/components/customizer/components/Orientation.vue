<template>
  <div class="p-3 border-bottom border-dashed">
    <h5 class="mb-3 fw-bold">Orientation</h5>
    <BRow class="g-3">
      <BCol cols="4" v-for="option in orientationOptions" :key="option.value">
        <div class="form-check card-radio">
          <input class="form-check-input" type="radio" name="data-orientation" :id="`layout-orientation-${option.value}`" :value="option.value" :checked="layout.orientation === option.value" @change="() => updateLayout({ orientation: option.value })" />
          <label class="form-check-label p-0 w-100" :for="`layout-orientation-${option.value}`">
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

import horizontalImg from '/images/layouts/orientation-horizontal.png'
import verticalImg from '/images/layouts/orientation-vertical.png'

const orientationOptions: CustomizationOptionType[] = [
  { value: 'vertical', image: verticalImg },
  { value: 'horizontal', image: horizontalImg },
]

const layoutStore = useLayout()

const { layout } = storeToRefs(layoutStore)
const { updateLayout } = layoutStore
</script>
