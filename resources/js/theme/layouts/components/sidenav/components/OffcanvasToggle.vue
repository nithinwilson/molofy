<template>
  <button class="button-close-offcanvas" @click="toggleMobileMenu">
    <Icon icon="menu-line" class="align-middle" />
  </button>
</template>

<script setup lang="ts">
import Icon from '@/theme/components/wrappers/Icon.vue'
import { useLayout } from '@/theme/stores/layout'
const { toggleMobileMenu } = useLayout()
</script>
