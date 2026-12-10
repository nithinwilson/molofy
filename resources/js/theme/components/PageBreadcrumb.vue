<template>
  <Head :title="title" />
  <div class="page-title-head d-flex align-items-center" :class="{ 'py-2': description }">
    <div class="flex-grow-1">
      <h4 class="fs-sm page-main-title fw-bold m-0">{{ title }}</h4>
      <p v-if="description" class="text-muted fs-sm mb-0">{{ description }}</p>
    </div>

    <div class="text-end">
      <ol class="breadcrumb m-0 py-0">
        <li class="breadcrumb-item d-flex align-items-center">
          <Link href="/">{{ META_DATA.name }}</Link>
        </li>
        <li v-if="subtitle" class="breadcrumb-item d-flex align-items-center">
          <Link :href="subtitleUrl ?? '#'">{{ subtitle }}</Link>
        </li>
        <li class="breadcrumb-item active">{{ title }}</li>
      </ol>
    </div>
  </div>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'

import { META_DATA } from '@/theme/config/constants'

type PropsType = {
  title: string
  subtitle?: string
  subtitleUrl?: string
  description?: string
}

const props = defineProps<PropsType>()
</script>
