<script setup lang="ts">
import { BButton } from 'bootstrap-vue-next';
import { useProviderCard } from '@/composables/providers/useProviderCard';
import { useTranslations } from '@/composables/useTranslations';
import Icon from '@/theme/components/wrappers/Icon.vue';
import type {
    ProviderBoat,
    ProviderCardEmits,
    ProviderCardProps,
} from '@/types/provider';

defineProps<ProviderCardProps>();
const emit = defineEmits<ProviderCardEmits>();

const { t } = useTranslations();
const { pinVisible, copied, togglePin, copyLink } = useProviderCard();

/**
 * Format the experience time range as HH:MM–HH:MM, or a dash when unset.
 */
const timeRange = (
    departure: string | null,
    returning: string | null,
): string => (departure && returning ? `${departure}–${returning}` : '—');

/**
 * Describe the boat type and guest capacity on one line.
 */
const boatSubtitle = (boat: ProviderBoat): string =>
    `${boat.boat_type} · ${t('Up to :count guests', { count: boat.max_capacity })}`;
</script>

<template>
    <div class="border rounded-3 p-3 mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="avatar-sm">
                    <span
                        class="avatar-title bg-warning-subtle text-warning rounded"
                    >
                        <Icon icon="ship-line" class="fs-lg" />
                    </span>
                </span>
                <div>
                    <h5 class="mb-0 fs-base">{{ provider.company_name }}</h5>
                    <span class="text-muted fs-xs">
                        {{ t(':count boats', { count: provider.boats_count }) }}
                        ·
                        {{
                            t(':count experiences', {
                                count: provider.experiences_count,
                            })
                        }}
                    </span>
                </div>
            </div>
            <BButton
                variant="light"
                size="sm"
                class="btn-icon"
                :title="t('View operator')"
                :aria-label="t('View operator')"
                @click="emit('view', provider)"
            >
                <Icon icon="eye-line" class="fs-lg" />
            </BButton>
        </div>

        <div class="text-uppercase text-muted fs-xs fw-semibold mt-3 mb-2">
            {{ t('Boats & experiences') }}
        </div>

        <div
            v-for="boat in provider.boats"
            :key="boat.id"
            class="border rounded-3 p-2 mb-2"
        >
            <div
                class="d-flex align-items-center justify-content-between gap-2"
            >
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar-sm">
                        <span
                            class="avatar-title bg-warning-subtle text-warning rounded"
                        >
                            <Icon icon="sailboat-line" class="fs-lg" />
                        </span>
                    </span>
                    <div>
                        <div class="fw-semibold">
                            {{ boat.name }}
                            <span
                                v-if="!boat.is_active"
                                class="badge badge-label bg-danger-subtle text-danger ms-1"
                            >
                                {{ t('Inactive') }}
                            </span>
                        </div>
                        <span class="text-muted fs-xs">{{
                            boatSubtitle(boat)
                        }}</span>
                    </div>
                </div>
                <BButton
                    v-if="canEditBoats"
                    variant="light"
                    size="sm"
                    class="btn-icon text-warning"
                    :title="t('Edit boat experiences')"
                    :aria-label="t('Edit boat experiences')"
                    @click="emit('edit-boat', provider, boat)"
                >
                    <Icon icon="edit-line" class="fs-lg" />
                </BButton>
            </div>

            <div
                v-for="experience in boat.experiences"
                :key="experience.id"
                class="d-flex align-items-center justify-content-between gap-2 border rounded-2 px-2 py-1 mt-2"
            >
                <div>
                    <div class="fs-sm">
                        {{ experience.title }}
                        <span
                            v-if="!experience.is_active"
                            class="badge badge-label bg-danger-subtle text-danger ms-1"
                        >
                            {{ t('Inactive') }}
                        </span>
                    </div>
                    <span class="text-warning fs-xs">{{
                        t('Online limit :count', {
                            count: boat.online_seat_limit,
                        })
                    }}</span>
                </div>
                <span class="text-muted fs-xs text-nowrap">
                    {{
                        timeRange(
                            experience.default_departure_time,
                            experience.default_return_time,
                        )
                    }}
                </span>
            </div>
        </div>

        <template v-if="provider.scan_access?.scan_link">
            <div
                class="d-flex align-items-center justify-content-between gap-2 bg-light rounded-3 p-2 mb-2"
            >
                <div class="d-flex align-items-center gap-2 text-truncate">
                    <span class="avatar-sm flex-shrink-0">
                        <span
                            class="avatar-title bg-warning-subtle text-warning rounded"
                        >
                            <Icon icon="link" class="fs-lg" />
                        </span>
                    </span>
                    <div class="text-truncate">
                        <div class="text-muted fs-xs">
                            {{ t('Private scan link') }}
                        </div>
                        <div class="fw-medium text-truncate">
                            {{ provider.scan_access.scan_link }}
                        </div>
                    </div>
                </div>
                <BButton
                    variant="light"
                    size="sm"
                    class="btn-icon"
                    :title="copied ? t('Copied') : t('Copy link')"
                    :aria-label="t('Copy link')"
                    @click="copyLink(provider.scan_access.scan_link)"
                >
                    <Icon
                        :icon="copied ? 'check-line' : 'file-copy-line'"
                        class="fs-lg"
                    />
                </BButton>
            </div>

            <div
                class="d-flex align-items-center justify-content-between gap-2 bg-light rounded-3 p-2 mb-2"
            >
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar-sm">
                        <span
                            class="avatar-title bg-warning-subtle text-warning rounded"
                        >
                            <Icon icon="lock-line" class="fs-lg" />
                        </span>
                    </span>
                    <div>
                        <div class="text-muted fs-xs">{{ t('Scan PIN') }}</div>
                        <div v-if="provider.scan_access.pin" class="fw-medium">
                            {{
                                pinVisible ? provider.scan_access.pin : '••••••'
                            }}
                        </div>
                        <div v-else class="text-muted fs-sm">
                            {{
                                t(
                                    'PIN not available. Renew to issue a new one.',
                                )
                            }}
                        </div>
                    </div>
                </div>
                <BButton
                    v-if="provider.scan_access.pin"
                    variant="light"
                    size="sm"
                    class="btn-icon"
                    :title="pinVisible ? t('Hide PIN') : t('Show PIN')"
                    :aria-label="pinVisible ? t('Hide PIN') : t('Show PIN')"
                    @click="togglePin"
                >
                    <Icon
                        :icon="pinVisible ? 'eye-off-line' : 'eye-line'"
                        class="fs-lg"
                    />
                </BButton>
            </div>
        </template>
        <p v-else-if="canRenew" class="text-muted fs-sm mb-2">
            {{ t('No scan link issued yet. Renew to create one.') }}
        </p>

        <BButton
            v-if="canRenew"
            variant="light"
            class="w-100"
            :disabled="renewing"
            @click="emit('renew', provider)"
        >
            <Icon icon="refresh-line" class="me-1" />
            {{ t('Renew scan link and PIN') }}
        </BButton>
    </div>
</template>
