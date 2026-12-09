
<script setup lang="ts">
defineProps<{
    label: string
    value: string | number | null
}>()
</script>

<template>
    <div class="d-flex justify-content-between align-items-start gap-3 py-2">
        <span class="text-muted">
            {{ label }}
        </span>

        <span class="text-end fw-medium">
            {{ value ?? '—' }}
        </span>
    </div>
</template>
