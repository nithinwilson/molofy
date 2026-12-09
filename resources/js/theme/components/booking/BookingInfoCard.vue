<script setup lang="ts">
import { useId } from 'vue'

defineProps<{
    title: string
}>()

const titleId = `booking-card-${useId()}`
</script>

<template>
    <section
        class="card border h-100"
        :aria-labelledby="titleId"
    >
        <div class="card-header bg-transparent">
            <h3 :id="titleId" class="card-title mb-0">
                {{ title }}
            </h3>
        </div>

        <div class="card-body">
            <slot />
        </div>
    </section>
</template>