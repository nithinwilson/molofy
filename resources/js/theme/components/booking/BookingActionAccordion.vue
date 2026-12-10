
<script setup lang="ts">
import { useId } from 'vue'
import Icon from '@/theme/components/wrappers/Icon.vue'

const props = withDefaults(defineProps<{
    title: string
    icon: string
    onHeaderClick?: () => void
    expandable?: boolean
}>(), {
    expandable: true,
})

const contentId = `booking-action-${useId()}`

const iconName = (name: string) =>
    name.startsWith('ri-') ? name.slice(3) : name

function handleHeaderClick(event: MouseEvent) {
    if (!props.expandable) {
        event.preventDefault()
        props.onHeaderClick?.()
    }
}
</script>

<template>
    <details
        class="card border mb-3"
        :class="{ 'action-click-only': !expandable }"
    >
        <summary
            class="card-header bg-transparent d-flex align-items-center gap-3 py-3"
            @click="handleHeaderClick"
        >
            <span
                class="d-inline-flex align-items-center justify-content-center rounded bg-warning-subtle p-2"
                aria-hidden="true"
            >
                <Icon :icon="iconName(props.icon)" />
            </span>

            <span class="flex-grow-1 fw-medium">
                {{ title }}
            </span>

            <!-- Show dropdown icon only for expandable actions -->
            <Icon
                v-if="expandable"
                icon="arrow-down-s-line"
                class="accordion-chevron"
                aria-hidden="true"
            />
        </summary>

        <div
            v-if="expandable"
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
        outline: 3px solid var(--theme-primary);
        outline-offset: 3px;
        border-radius: 4px;
    }
}

.accordion-chevron {
    font-size: 1.25rem;
    color: var(--theme-secondary-color);
    transition: transform 0.2s ease;
}

details[open] .accordion-chevron {
    transform: rotate(180deg);
}
</style>
