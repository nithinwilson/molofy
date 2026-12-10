<script setup lang="ts">
import { BCard, BCardBody, BFormInput } from 'bootstrap-vue-next';
import { computed } from 'vue';
import { useTranslations } from '@/composables/useTranslations';
import Icon from '@/theme/components/wrappers/Icon.vue';
import type { FilterField } from '@/types/filter';

const props = defineProps<{ fields: FilterField[] }>();
const model = defineModel<Record<string, string>>({ required: true });

const { t } = useTranslations();

const searchFields = computed(() =>
    props.fields.filter((field) => field.type === 'search'),
);
const selectFields = computed(() =>
    props.fields.filter((field) => field.type === 'select'),
);

/**
 * Replace the model so the parent is notified of the change.
 */
const update = (key: string, value: string): void => {
    if (model.value[key] !== value) {
        model.value = { ...model.value, [key]: value };
    }
};
</script>

<template>
    <BCard no-body>
        <BCardBody class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap gap-2">
                <div v-for="field in searchFields" :key="field.key" class="app-search">
                    <BFormInput :model-value="model[field.key]" :debounce="300" type="search"
                        :placeholder="field.placeholder" @update:model-value="
                            (value) => update(field.key, String(value ?? ''))
                        " />
                    <Icon icon="search-line" class="app-search-icon text-muted" />
                </div>
            </div>

            <div v-if="selectFields.length" class="d-flex flex-wrap align-items-center gap-2">
                <span class="me-2 fw-semibold">{{ t('Filter By:') }}</span>

                <div v-for="field in selectFields" :key="field.key" :class="{ 'app-search': field.icon }">
                    <select :value="model[field.key]" class="form-select form-control" @change="
                        update(
                            field.key,
                            ($event.target as HTMLSelectElement).value,
                        )
                        ">
                        <option value="">{{ field.placeholder }}</option>
                        <option v-for="option in field.options" :key="option.value" :value="option.value">
                            {{ option.label }}
                        </option>
                    </select>
                    <Icon v-if="field.icon" :icon="field.icon" class="app-search-icon text-muted" />
                </div>
            </div>
        </BCardBody>
    </BCard>
</template>