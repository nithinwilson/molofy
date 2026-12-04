<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BookingForm from '@/components/bookings/BookingForm.vue';
import Heading from '@/components/Heading.vue';
import { create, index as bookings } from '@/routes/bookings';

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
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Bookings',
                href: bookings(),
            },
            {
                title: 'Create',
                href: create(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Create booking" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading
            title="Create booking"
            description="Select a boat and departure, then enter contact details"
        />

        <BookingForm
            :boat-types="boatTypes"
            :boats="boats"
            :departures="departures"
            :passenger-categories="passengerCategories"
        />
    </div>
</template>
