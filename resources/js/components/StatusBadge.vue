<script setup lang="ts">
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';

const props = defineProps<{
    status: string;
    label?: string;
}>();

const toneClasses: Record<string, string> = {
    pending:
        'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
    confirmed:
        'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
    onboarded: 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-300',
    cancelled: 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
    refunded:
        'bg-violet-100 text-violet-800 dark:bg-violet-500/20 dark:text-violet-300',
    scheduled: 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-300',
    completed:
        'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
    active: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
    inactive: 'bg-muted text-muted-foreground',
};

const classes = computed<string>(
    () => toneClasses[props.status] ?? 'bg-muted text-muted-foreground',
);
</script>

<template>
    <Badge
        variant="outline"
        :class="['border-transparent capitalize', classes]"
    >
        {{ label ?? status }}
    </Badge>
</template>
