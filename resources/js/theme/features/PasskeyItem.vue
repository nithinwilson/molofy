<script setup lang="ts">
import { BButton, BModal } from 'bootstrap-vue-next';
import { ref } from 'vue';
import Icon from '@/theme/components/wrappers/Icon.vue';
import type { Passkey } from '@/types/auth';

const props = defineProps<{
    passkey: Passkey;
}>();

const emit = defineEmits<{
    remove: [id: number, onError: () => void];
}>();

const isDeleting = ref(false);
const showModal = ref(false);

const handleDelete = () => {
    isDeleting.value = true;
    emit('remove', props.passkey.id, () => {
        isDeleting.value = false;
        showModal.value = false;
    });
};
</script>

<template>
    <div
        class="d-flex align-items-center justify-content-between border-bottom p-3"
    >
        <div class="d-flex align-items-center gap-3">
            <span class="avatar-sm">
                <span class="avatar-title rounded-circle bg-light text-muted">
                    <Icon icon="key-2-line" />
                </span>
            </span>
            <div>
                <div class="fw-semibold">{{ passkey.name }}</div>
                <div class="text-muted fs-sm">
                    Added {{ passkey.created_at_diff }}
                    <template v-if="passkey.last_used_at_diff">
                        · Last used {{ passkey.last_used_at_diff }}
                    </template>
                </div>
            </div>
        </div>

        <BButton
            variant="outline-danger"
            size="sm"
            @click="showModal = true"
        >
            <Icon icon="delete-bin-line" />
        </BButton>

        <BModal
            v-model="showModal"
            title="Remove passkey"
            ok-only
            teleport-disabled
        >
            <p>
                Remove &quot;{{ passkey.name }}&quot;? You will no longer be able
                to use it to sign in.
            </p>
            <template #footer>
                <BButton variant="light" @click="showModal = false">
                    Cancel
                </BButton>
                <BButton
                    variant="danger"
                    :disabled="isDeleting"
                    @click="handleDelete"
                >
                    {{ isDeleting ? 'Removing...' : 'Remove passkey' }}
                </BButton>
            </template>
        </BModal>
    </div>
</template>