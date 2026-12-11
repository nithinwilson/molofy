<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import {
    BAlert,
    BButton,
    BCard,
    BCardBody,
    BCardHeader,
    BFormInput,
} from 'bootstrap-vue-next';
import { computed } from 'vue';
import { useTranslations } from '@/composables/useTranslations';
import InputError from '@/theme/components/InputError.vue';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
import Icon from '@/theme/components/wrappers/Icon.vue';
import BoatCancellationSettingController from '@/actions/App/Modules/Setting/Http/Controllers/BoatCancellationSettingController';
import type { CancellationSettingsPageProps } from '@/types/cancellation-settings';

const props = defineProps<CancellationSettingsPageProps>();

const { t, locale } = useTranslations();

const form = useForm({
    free_cancellation_hours: props.setting?.free_cancellation_hours ?? 24,
});

const rules = computed(() => [
    {
        icon: 'check-line',
        title: t('Within the free cancellation period'),
        description: t('Full deposit refund.'),
    },
    {
        icon: 'error-warning-line',
        title: t('After the cancellation deadline / No-show'),
        description: t(
            'No refund by default, unless the administrator approves a justified exception.',
        ),
    },
]);

const lastUpdated = computed(() => {
    if (!props.setting?.updated_at) {
        return null;
    }

    const updatedAt = new Date(props.setting.updated_at);
    const format = (options: Intl.DateTimeFormatOptions) =>
        new Intl.DateTimeFormat(locale.value.replace('_', '-'), options).format(
            updatedAt,
        );
    const values = {
        date: format({ dateStyle: 'long' }),
        time: format({ timeStyle: 'short' }),
    };
    const name = props.setting.updated_by_name;

    // Keep {name} unreplaced so the template can show it in bold.
    const [before, after = ''] = (
        name
            ? t('Last updated by {name} on {date}, at {time}.', values)
            : t('Last updated on {date}, at {time}.', values)
    ).split('{name}');

    return { before, name, after };
});

function submit(): void {
    form.put(BoatCancellationSettingController.update.url(), {
        preserveScroll: true,
    });
}
</script>

<template>
    <PageBreadcrumb
        :title="t('Cancellation Settings')"
        :description="
            t(
                'Define the free cancellation window and default refund behaviour.',
            )
        "
    />

    <BCard no-body class="rounded-4 shadow-sm cancellation-settings-card">
        <BCardHeader class="border-0 pb-0">
            <h4 class="card-title mb-0">{{ t('Cancellation Settings') }}</h4>
        </BCardHeader>

        <BCardBody>
            <form @submit.prevent="submit">
                <div class="mb-3">
                    <label for="free-cancellation-hours" class="form-label">
                        {{ t('Free cancellation period') }}
                    </label>
                    <div class="input-group">
                        <BFormInput
                            id="free-cancellation-hours"
                            v-model="form.free_cancellation_hours"
                            type="number"
                            min="0"
                            max="8760"
                            step="1"
                            required
                        />
                        <span class="input-group-text">
                            {{ t('Hours before departure') }}
                        </span>
                    </div>
                    <InputError
                        :message="form.errors.free_cancellation_hours"
                    />
                </div>

                <div
                    v-for="rule in rules"
                    :key="rule.icon"
                    class="d-flex gap-3 align-items-start border rounded-3 p-3 mb-3"
                >
                    <Icon :icon="rule.icon" class="flex-shrink-0 mt-1 fs-lg" />
                    <span>
                        <span class="fw-semibold d-block">{{
                            rule.title
                        }}</span>
                        <span class="text-muted small">
                            {{ rule.description }}
                        </span>
                    </span>
                </div>

                <BAlert show variant="light" class="border mb-4 d-flex gap-2">
                    <Icon
                        icon="information-line"
                        class="text-muted flex-shrink-0 mt-1"
                    />
                    <span class="text-muted">
                        {{
                            t(
                                'Cancellations are processed manually by the administrator. Setting changes apply to new bookings only.',
                            )
                        }}
                    </span>
                </BAlert>

                <BButton
                    type="submit"
                    class="w-100 btn-cancellation-save"
                    :disabled="form.processing"
                >
                    {{ t('Save settings') }}
                </BButton>

                <p v-if="lastUpdated" class="text-muted small mt-2 mb-0">
                    {{ lastUpdated.before }}
                    <strong v-if="lastUpdated.name" class="text-body">
                        {{ lastUpdated.name }}
                    </strong>
                    {{ lastUpdated.after }}
                </p>
            </form>
        </BCardBody>
    </BCard>
</template>

<style scoped>
.cancellation-settings-card {
    max-width: 640px;
}

.btn-cancellation-save {
    --bs-btn-color: #fff;
    --bs-btn-bg: #c4a04a;
    --bs-btn-border-color: #c4a04a;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #b08f3e;
    --bs-btn-hover-border-color: #b08f3e;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #9c7e35;
    --bs-btn-active-border-color: #9c7e35;
    --bs-btn-disabled-color: #fff;
    --bs-btn-disabled-bg: #c4a04a;
    --bs-btn-disabled-border-color: #c4a04a;
}
</style>
