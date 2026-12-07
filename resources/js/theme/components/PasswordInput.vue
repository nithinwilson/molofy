<script setup lang="ts">
import { BFormInput } from 'bootstrap-vue-next';
import { ref, useTemplateRef } from 'vue';

defineOptions({ inheritAttrs: false });

const props = defineProps<{
    autofocus?: boolean;
}>();

const showPassword = ref(false);
const inputRef = useTemplateRef('inputRef');

defineExpose({
    focus: () => inputRef.value?.$el?.focus(),
});
</script>

<template>
    <div class="input-group">
        <BFormInput
            v-focus="props.autofocus"
            ref="inputRef"
            :type="showPassword ? 'text' : 'password'"
            v-bind="$attrs"
        />
        <button
            type="button"
            class="btn btn-outline-secondary"
            :aria-label="showPassword ? 'Hide password' : 'Show password'"
            tabindex="-1"
            @click="showPassword = !showPassword"
        >
            <span v-if="showPassword">Hide</span>
            <span v-else>Show</span>
        </button>
    </div>
</template>