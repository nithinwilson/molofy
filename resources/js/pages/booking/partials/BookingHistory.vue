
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

// Temporary activity data.
// Later, this will come from Laravel.
const activities = computed(() => [
    {
        id: 1,
        date: 'December 12, 2026',
        time: '08:45',
        title: 'Guest checked in',
        description: 'QR ticket scanned at boarding.',
    },
    {
        id: 2,
        date: 'December 12, 2026',
        time: '07:03',
        title: 'Operator notified',
        description: `${props.booking.experience.operator} has received the booking notification.`,
    },
    {
        id: 3,
        date: 'December 12, 2026',
        time: '07:02',
        title: 'Confirmation email sent',
        description: `Guest confirmation sent to ${props.booking.guest.email}.`,
    },
    {
        id: 4,
        date: 'December 12, 2026',
        time: '07:01',
        title: 'Down payment',
        description: `€${props.booking.payment.deposit} recorded via Stripe.`,
    },
    {
        id: 5,
        date: 'December 12, 2026',
        time: '07:00 AM',
        title: 'Booking created',
        description: `${props.booking.guest.firstName} ${props.booking.guest.lastName} has reserved ${props.booking.passengers.adults + props.booking.passengers.children} places for ${props.booking.experience.name}.`,
    },
])

const internalNote =
    'The guest requested boarding in the morning if possible.'
</script>

<template>
    <section class="card mb-3">

        <!-- Header -->
        <div class="card-header bg-transparent">
            <h5 class="mb-1">Booking process</h5>

            <p class="text-muted mb-0">
                Chronological sequence of booking, payment, email,
                boarding and administrator actions.
            </p>
        </div>

        <div class="card-body">

            <!-- Activity rows -->
            <div
                v-for="activity in activities"
                :key="activity.id"
                class="booking-history-row"
            >
                <!-- First column: Date and time -->
                <time class="booking-history-date">
                    {{ activity.date }}
                    <span>{{ activity.time }}</span>
                </time>

                <!-- Second column: Title and description -->
                <div class="booking-history-description">
                    <strong>{{ activity.title }}</strong>
                    <p>{{ activity.description }}</p>
                </div>
            </div>

            <!-- Internal note -->
            <div class="booking-history-note">
                <i class="ri-information-line" aria-hidden="true"></i>

                <div>
                    <strong>Internal note</strong>
                    <p>{{ internalNote }}</p>
                </div>
            </div>

        </div>
    </section>
</template>

<style scoped lang="scss">
.booking-history-row {
    display: grid;
    grid-template-columns: 125px minmax(0, 1fr);
    gap: 12px;

    padding: 12px 0;
    border-bottom: 1px solid var(--bs-border-color);
}

.booking-history-date {
    color: var(--bs-secondary-color);
    font-size: 11px;
    line-height: 1.5;

    span {
        display: block;
    }
}

.booking-history-description {
    strong {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    p {
        margin-bottom: 0;
        color: var(--bs-secondary-color);
        font-size: 12px;
    }
}

.booking-history-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;

    margin-top: 12px;
    padding: 12px;

    border-radius: 6px;
    background: #edf3fa;
    color: #3476c7;

    font-size: 12px;

    i {
        font-size: 16px;
        flex-shrink: 0;
    }

    strong {
        display: block;
        margin-bottom: 2px;
    }

    p {
        margin-bottom: 0;
    }
}

@media (max-width: 576px) {
    .booking-history-row {
        grid-template-columns: 95px minmax(0, 1fr);
        gap: 8px;
    }
}
</style>
