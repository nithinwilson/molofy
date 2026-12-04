<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import BookingStatusDialog from '@/components/bookings/BookingStatusDialog.vue';
import Heading from '@/components/Heading.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { edit, index as bookingsIndex, show } from '@/routes/bookings';

const props = defineProps<{
    booking: {
        id: number;
        booking_number: string;
        boat: string | null;
        provider: string | null;
        trip: string | null;
        status: string;
        departure_date: string;
        departure_time: string;
        arrival_date: string;
        arrival_time: string;
        first_name: string;
        last_name: string;
        email: string;
        telephone: string;
        referral_source: string | null;
        street_house_number: string;
        postal_code_city: string;
        country: string;
        special_requests: string | null;
        newsletter_consent: boolean;
        total_amount: string;
        online_deposit: string;
        balance_to_pay: string;
        canceled_date: string | null;
        notes: string | null;
        passengers: Array<{
            passenger_category: string | null;
            booked_count: number;
            cancelled_count: number;
            booking_amount: string;
        }>;
    };
    statuses: string[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Bookings',
                href: bookingsIndex(),
            },
            {
                title: 'Details',
                href: bookingsIndex(),
            },
        ],
    },
});

const dialogOpen = ref<boolean>(false);
const presetStatus = ref<string | null>(null);

const canCancel = computed<boolean>(
    () => !['cancelled', 'refunded'].includes(props.booking.status),
);
const canRefund = computed<boolean>(
    () => props.booking.status !== 'refunded',
);

/**
 * Open the status dialog, optionally preselecting a status.
 */
const openDialog = (status: string | null = null): void => {
    presetStatus.value = status;
    dialogOpen.value = true;
};
</script>

<template>
    <Head :title="`Booking ${booking.booking_number}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                :title="`Booking ${booking.booking_number}`"
                description="Trip, passengers, amounts and contact details"
            />

            <div class="flex flex-wrap items-center gap-2">
                <StatusBadge :status="booking.status" />
                <Button variant="outline" size="sm" as-child>
                    <Link :href="edit(booking.id)">Edit</Link>
                </Button>
                <Button variant="outline" size="sm" @click="openDialog()">
                    Change status
                </Button>
                <Button
                    v-if="canCancel"
                    variant="outline"
                    size="sm"
                    @click="openDialog('cancelled')"
                >
                    Cancel booking
                </Button>
                <Button
                    v-if="canRefund"
                    variant="destructive"
                    size="sm"
                    @click="openDialog('refunded')"
                >
                    Refund
                </Button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="space-y-3 rounded-xl border p-4">
                <h2 class="text-base font-medium">Trip</h2>
                <dl class="grid grid-cols-[10rem_1fr] gap-y-2 text-sm">
                    <dt class="text-muted-foreground">Boat</dt>
                    <dd>{{ booking.boat ?? '—' }}</dd>
                    <dt class="text-muted-foreground">Provider</dt>
                    <dd>{{ booking.provider ?? '—' }}</dd>
                    <dt class="text-muted-foreground">Trip</dt>
                    <dd>{{ booking.trip ?? '—' }}</dd>
                    <dt class="text-muted-foreground">Departure</dt>
                    <dd>
                        {{ booking.departure_date }} {{ booking.departure_time }}
                    </dd>
                    <dt class="text-muted-foreground">Arrival</dt>
                    <dd>
                        {{ booking.arrival_date }} {{ booking.arrival_time }}
                    </dd>
                </dl>
            </section>

            <section class="space-y-3 rounded-xl border p-4">
                <h2 class="text-base font-medium">Amounts</h2>
                <dl class="grid grid-cols-[10rem_1fr] gap-y-2 text-sm">
                    <dt class="text-muted-foreground">Total</dt>
                    <dd>{{ booking.total_amount }}</dd>
                    <dt class="text-muted-foreground">Online deposit</dt>
                    <dd>{{ booking.online_deposit }}</dd>
                    <dt class="text-muted-foreground">Balance to pay</dt>
                    <dd>{{ booking.balance_to_pay }}</dd>
                    <template v-if="booking.canceled_date">
                        <dt class="text-muted-foreground">Canceled on</dt>
                        <dd>{{ booking.canceled_date }}</dd>
                    </template>
                </dl>
            </section>

            <section class="space-y-3 rounded-xl border p-4 lg:col-span-2">
                <h2 class="text-base font-medium">Passengers</h2>
                <table class="w-full text-left text-sm">
                    <thead class="border-b text-muted-foreground">
                        <tr>
                            <th class="py-2 font-medium">Category</th>
                            <th class="py-2 font-medium">Passengers</th>
                            <th class="py-2 font-medium">Cancelled</th>
                            <th class="py-2 text-right font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(passenger, index) in booking.passengers"
                            :key="index"
                            class="border-b last:border-0"
                        >
                            <td class="py-2">
                                {{ passenger.passenger_category ?? '—' }}
                            </td>
                            <td class="py-2">{{ passenger.booked_count }}</td>
                            <td class="py-2">{{ passenger.cancelled_count }}</td>
                            <td class="py-2 text-right">
                                {{ passenger.booking_amount }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="space-y-3 rounded-xl border p-4">
                <h2 class="text-base font-medium">Contact</h2>
                <dl class="grid grid-cols-[10rem_1fr] gap-y-2 text-sm">
                    <dt class="text-muted-foreground">Name</dt>
                    <dd>{{ booking.first_name }} {{ booking.last_name }}</dd>
                    <dt class="text-muted-foreground">Email</dt>
                    <dd>{{ booking.email }}</dd>
                    <dt class="text-muted-foreground">Telephone</dt>
                    <dd>{{ booking.telephone }}</dd>
                    <dt class="text-muted-foreground">Address</dt>
                    <dd>
                        {{ booking.street_house_number }},
                        {{ booking.postal_code_city }}, {{ booking.country }}
                    </dd>
                    <dt class="text-muted-foreground">Referral</dt>
                    <dd>{{ booking.referral_source ?? '—' }}</dd>
                    <dt class="text-muted-foreground">Newsletter</dt>
                    <dd>{{ booking.newsletter_consent ? 'Yes' : 'No' }}</dd>
                </dl>
            </section>

            <section class="space-y-3 rounded-xl border p-4">
                <h2 class="text-base font-medium">Requests and notes</h2>
                <dl class="grid grid-cols-[10rem_1fr] gap-y-2 text-sm">
                    <dt class="text-muted-foreground">Special requests</dt>
                    <dd class="whitespace-pre-line">
                        {{ booking.special_requests ?? '—' }}
                    </dd>
                    <dt class="text-muted-foreground">Notes</dt>
                    <dd class="whitespace-pre-line">
                        {{ booking.notes ?? '—' }}
                    </dd>
                </dl>
            </section>
        </div>

        <div>
            <Button variant="outline" as-child>
                <Link :href="bookingsIndex()">Back to bookings</Link>
            </Button>
        </div>
    </div>

    <BookingStatusDialog
        v-model:open="dialogOpen"
        :booking-id="booking.id"
        :statuses="statuses"
        :current-status="booking.status"
        :notes="booking.notes"
        :preset-status="presetStatus"
    />
</template>
