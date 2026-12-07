<template>
    <BCard no-body class="m-0 rounded-4">
        <BCardHeader class="border-0">
            <h4 class="card-title mb-0">{{ item.title }}</h4>
        </BCardHeader>
        <BCardBody class="pt-0">
            <div
                class="d-flex align-items-center justify-content-center gap-2 mb-2 py-1"
            >
                <div class="avatar-md flex-shrink-0">
                    <span
                        class="avatar-title rounded-circle"
                        :class="item.bgClass"
                    >
                        <Icon :icon="item.icon" class="fs-xxl" />
                    </span>
                </div>
                <h3 class="mb-0 fw-bold">{{ item.display }}</h3>
            </div>
            <p class="mb-0 text-muted">
                <span
                    class="me-2"
                    :class="
                        item.changeType === 'up'
                            ? 'text-success'
                            : 'text-danger'
                    "
                >
                    {{ item.change }}
                </span>
                <span class="text-nowrap">{{ item.note }}</span>
            </p>
        </BCardBody>
    </BCard>
</template>

<script setup lang="ts">
import { BCard, BCardBody, BCardHeader } from 'bootstrap-vue-next';
import Icon from '@/theme/components/wrappers/Icon.vue';

export type StatItem = {
    title: string;
    display: string;
    icon: string;
    bgClass: string;
    change: string;
    changeType: 'up' | 'down';
    note: string;
};

defineProps<{
    item: StatItem;
}>();
</script>