<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import BookingForm from '@/components/bookings/BookingForm.vue';
import Heading from '@/components/Heading.vue';
import { create, index as bookings } from '@/routes/bookings';

defineProps<{
    boatTypes: Array<{ id: number; name: string }>;
    categories: Array<{ id: number; name: string }>;
    boats: Array<{
        id: number;
        name: string;
        category_id: number;
        boat_type_id: number;
        provider_id: number;
    }>;
    trips: Array<{
        id: number;
        boat_id: number;
        tour_date: string;
        time: string;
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
            description="Select a boat and trip, then enter contact details"
        />

        <BookingForm
            :boat-types="boatTypes"
            :categories="categories"
            :boats="boats"
            :trips="trips"
            :passenger-categories="passengerCategories"
        />
    </div>
</template>
