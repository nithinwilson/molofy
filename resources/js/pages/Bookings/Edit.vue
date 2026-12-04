<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BookingForm from '@/components/bookings/BookingForm.vue';
import Heading from '@/components/Heading.vue';
import { index as bookings } from '@/routes/bookings';

defineProps<{
    boatTypes: Array<{ id: number; name: string }>;
    boats: Array<{
        id: number;
        name: string;
        boat_type_id: number;
    }>;
    departures: Array<{
        id: number;
        boat_id: number;
        trip: string;
        departure_date: string;
        departure_time: string;
        arrival_time: string;
        prices: Record<number, string>;
    }>;
    passengerCategories: Array<{ id: number; name: string }>;
    booking: {
        id: number;
        boat_id: number;
        departure_id: number;
        online_deposit: string;
        passengers: Array<{
            passenger_category_id: number;
            booked_count: number;
        }>;
        first_name: string | null;
        last_name: string | null;
        email: string | null;
        telephone: string | null;
        referral_source: string | null;
        street_house_number: string | null;
        postal_code_city: string | null;
        country: string | null;
        special_requests: string | null;
        newsletter_consent: boolean;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Bookings',
                href: bookings(),
            },
            {
                title: 'Edit',
                href: bookings(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Edit booking" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading
            title="Edit booking"
            description="Update departure selection and contact details"
        />

        <BookingForm
            :boat-types="boatTypes"
            :boats="boats"
            :departures="departures"
            :passenger-categories="passengerCategories"
            :booking="{
                id: booking.id,
                boat_id: booking.boat_id,
                departure_id: booking.departure_id,
                online_deposit: booking.online_deposit,
                passengers: booking.passengers,
                first_name: booking.first_name ?? '',
                last_name: booking.last_name ?? '',
                email: booking.email ?? '',
                telephone: booking.telephone ?? '',
                referral_source: booking.referral_source ?? '',
                street_house_number: booking.street_house_number ?? '',
                postal_code_city: booking.postal_code_city ?? '',
                country: booking.country ?? '',
                special_requests: booking.special_requests ?? '',
                newsletter_consent: booking.newsletter_consent,
            }"
        />
    </div>
</template>
