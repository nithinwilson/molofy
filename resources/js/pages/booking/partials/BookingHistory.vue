
<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
    booking: {
        reference: string
        guest: {
            firstName: string
            lastName: string
            email: string
        }
        experience: {
            name: string
            operator: string
        }
        payment: {
            deposit: number
        }
        passengers: {
            adults: number
            children: number
        }
    }
}>()

// Temporary frontend activity data.
// Later, this will come from Laravel.
const activities = computed(() => [
    {
        id: 1,
        title: 'Guest checked in',
        description: 'QR ticket scanned at boarding.',
        date: 'December 12, 2026',
        time: '08:45',
    },
    {
        id: 2,
        title: 'Operator notified',
        description: `${props.booking.experience.operator} has received the booking notification.`,
        date: 'December 12, 2026',
        time: '07:03',
    },
    {
        id: 3,
        title: 'Confirmation email sent',
        description: `Guest confirmation sent to ${props.booking.guest.email}.`,
        date: 'December 12, 2026',
        time: '07:02',
    },
    {
        id: 4,
        title: 'Down payment',
        description: `€${props.booking.payment.deposit} recorded via Stripe.`,
        date: 'December 12, 2026',
        time: '07:01',
    },
    {
        id: 5,
        title: 'Booking created',
        description: `${props.booking.guest.firstName} ${props.booking.guest.lastName} has reserved ${props.booking.passengers.adults + props.booking.passengers.children} places for ${props.booking.experience.name}.`,
        date: 'December 12, 2026',
        time: '07:00',
    },
])

const internalNote =
    'The guest requested boarding in the morning if possible.'
</script>

<template>
    <section
        class="card booking-history-card"
        aria-labelledby="booking-history-heading"
    >
        <!-- Card heading -->
        <div class="card-header bg-transparent">
            <h2
                id="booking-history-heading"
                class="h5 mb-1"
            >
                Booking process
            </h2>

            <p class="text-muted mb-0">
                Chronological sequence of booking, payment, email, boarding
                and administrator actions.
            </p>
        </div>

        <!-- Activity history -->
        <div class="card-body">
            <div class="booking-history-list">
                <article
                    v-for="activity in activities"
                    :key="activity.id"
                    class="booking-history-item"
                >
                    <time class="booking-history-date">
                        {{ activity.date }}
                        <span>{{ activity.time }}</span>
                    </time>

                    <div class="booking-history-content">
                        <h3 class="booking-history-title">
                            {{ activity.title }}
                        </h3>

                        <p class="booking-history-description">
                            {{ activity.description }}
                        </p>
                    </div>
                </article>
            </div>

            <!-- Internal note -->
            <div
                v-if="internalNote"
                class="booking-history-note"
                role="note"
            >
                <i
                    class="ri-information-line"
                    aria-hidden="true"
                ></i>

                <div>
                    <strong>Internal note</strong>

                    <p class="mb-0">
                        {{ internalNote }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped lang="scss">
.booking-history-card {
    border: 1px solid var(--bs-border-color);
    border-radius: 6px;
    overflow: hidden;
}

.booking-history-card > .card-header {
    padding: 14px 18px;
    border-bottom: 1px dashed var(--bs-border-color);
}

.booking-history-card > .card-body {
    padding: 10px 18px 18px;
}

.booking-history-item {
    display: grid;
    grid-template-columns: 105px minmax(0, 1fr);
    gap: 12px;

    padding: 12px 0;
    border-bottom: 1px solid var(--bs-border-color);

    &:last-child {
        border-bottom: none;
    }
}

.booking-history-date {
    display: flex;
    flex-direction: column;
    color: var(--bs-secondary-color);
    font-size: 11px;
    line-height: 1.5;
}

.booking-history-content {
    min-width: 0;
}

.booking-history-title {
    margin-bottom: 3px;
    font-size: 13px;
    font-weight: 600;
    color: var(--bs-body-color);
}

.booking-history-description {
    margin-bottom: 0;
    color: var(--bs-secondary-color);
    font-size: 12px;
    line-height: 1.5;
}

.booking-history-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;

    margin-top: 12px;
    padding: 11px;

    border-radius: 6px;
    background: var(--bs-info-bg-subtle);
    color: var(--bs-info-text-emphasis);

    font-size: 12px;

    i {
        font-size: 16px;
        flex-shrink: 0;
    }

    strong {
        display: block;
        margin-bottom: 2px;
    }
}

@media (max-width: 576px) {
    .booking-history-item {
        grid-template-columns: 85px minmax(0, 1fr);
        gap: 8px;
    }

    .booking-history-card > .card-body {
        padding: 10px 12px 14px;
    }
}
</style>
