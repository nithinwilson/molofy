
<script setup lang="ts">
import { useId } from 'vue'

defineProps<{
    title: string
    icon: string
    onHeaderClick?: () => void
    clickOnly?: boolean
}>()

const contentId = `booking-action-${useId()}`
</script>

<template>
    <details class="card border mb-3">
        <summary
            class="card-header bg-transparent d-flex align-items-center gap-3 py-3"
                @click="clickOnly ? ($event.preventDefault(), onHeaderClick?.()) : undefined"
        >
            <span
                class="d-inline-flex align-items-center justify-content-center rounded bg-warning-subtle p-2"
                aria-hidden="true"
            >
                <i :class="icon"></i>
            </span>

            <span class="flex-grow-1 fw-medium">
                {{ title }}
            </span>
        </summary>

        <div
            :id="contentId"
            class="card-body"
        >
            <slot />
        </div>
    </details>
</template>

<style scoped lang="scss">
summary {
    cursor: pointer;
    list-style: none;

    &::-webkit-details-marker {
        display: none;
    }

    &:focus-visible {
        outline: 3px solid var(--bs-primary);
        outline-offset: 3px;
        border-radius: 4px;
    }
}
</style>
