<template>
  <IconifyIcon v-bind="$props" :icon="`ri:${icon}`" />
</template>

<script setup lang="ts">
import { Icon as IconifyIcon } from '@iconify/vue'

type Props = { icon: string }

defineProps<Props>()
</script>
