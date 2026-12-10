<template>
  <div class="p-3 border-bottom border-dashed">
    <h5 class="mb-3 fw-bold">Select Theme</h5>
    <BRow class="g-3">
      <BCol cols="6" v-for="option in skinOptions" :key="option.value">
        <div class="form-check card-radio">
          <input class="form-check-input" type="radio" name="data-skin" :id="`demo-skin-${option.value}`" :value="option.value" :checked="layout.skin === option.value" @change="() => updateLayout({ skin: option.value })" />
          <label class="form-check-label p-0 w-100" :for="`demo-skin-${option.value}`">
            <img :src="option.image" alt="layout-img" class="img-fluid" />
          </label>
        </div>
        <h5 class="text-center text-muted mt-2 mb-0">{{ toPascalCase(option.value) }}</h5>
      </BCol>
    </BRow>
  </div>
</template>

<script setup lang="ts">
import { storeToRefs } from 'pinia'
import type { CustomizationOptionType } from '@/theme/layouts/components/customizer/index.vue'
import { useLayout } from '@/theme/stores/layout'
import { toPascalCase } from '@/theme/utils/helpers'

import defaultImg from '/images/layouts/skin-default.png'

import flatImg from '/images/layouts/skin-flat.png'
import galaxyImg from '/images/layouts/skin-galaxy.png'

import minimalImg from '/images/layouts/skin-minimal.png'
import modernImg from '/images/layouts/skin-modern.png'

const skinOptions: CustomizationOptionType[] = [
  { value: 'default', image: defaultImg },
  { value: 'minimal', image: minimalImg },
  { value: 'modern', image: modernImg },
  { value: 'flat', image: flatImg },
  { value: 'galaxy', image: galaxyImg },
]

const layoutStore = useLayout()

const { layout } = storeToRefs(layoutStore)
const { updateLayout } = layoutStore
</script>
