<template>
  <IconifyIcon :icon="resolvedIcon" />
</template>

<script setup lang="ts">
import { Icon as IconifyIcon } from '@iconify/vue'
import { computed } from 'vue'

const props = withDefaults(defineProps<{
  icon: string
  set?: string
}>(), {
  set: 'ri',
})

const resolvedIcon = computed(() => {
  if (props.icon.includes(':')) {
    return props.icon
  }

  const name = props.icon.startsWith('ri-') ? props.icon.slice(3) : props.icon

  return `${props.set}:${name}`
})
</script>
