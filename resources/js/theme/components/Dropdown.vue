<template>
  <component :is="is ?? 'div'" ref="dropdown" class="dropdown" v-bind="$attrs">
    <slot />
  </component>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'

type DropDownPropType = {
  is?: string
}

defineProps<DropDownPropType>()

const dropdown = ref()

onMounted(async () => {
  if (!dropdown.value || typeof window === 'undefined' || document.readyState === 'loading') {
    return
  }

  const { Dropdown } = await import('bootstrap')
  Dropdown.getOrCreateInstance(dropdown.value)
})
</script>
