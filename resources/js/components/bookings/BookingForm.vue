<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import BoatBookingController from '@/actions/App/Modules/Booking/Http/Controllers/BoatBookingController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index as bookingsIndex } from '@/routes/bookings';

type Option = { id: number; name: string };

type BoatOption = {
    id: number;
    name: string;
    boat_type_id: number;
};

type DepartureOption = {
    id: number;
    boat_id: number;
    trip: string;
    departure_date: string;
    departure_time: string;
    arrival_time: string;
    prices: Record<number, string>;
};

type PassengerRow = {
    passenger_category_id: number;
    booked_count: number;
};

type BookingFormData = {
    departure_id: number;
    online_deposit: string;
    passengers: PassengerRow[];
    first_name: string;
    last_name: string;
    email: string;
    telephone: string;
    referral_source: string;
    street_house_number: string;
    postal_code_city: string;
    country: string;
    special_requests: string;
    newsletter_consent: boolean;
};

const props = defineProps<{
    boatTypes: Option[];
    boats: BoatOption[];
    departures: DepartureOption[];
    passengerCategories: Option[];
    booking?: BookingFormData & { id: number; boat_id: number };
}>();

const selectedBoatTypeId = ref<number>(0);
const selectedBoatId = ref<number>(props.booking?.boat_id ?? 0);
const selectedDate = ref<string>('');

const form = useForm<BookingFormData>({
    departure_id: props.booking?.departure_id ?? 0,
    online_deposit: props.booking?.online_deposit?.toString() ?? '',
    passengers: props.passengerCategories.map((category) => {
        const booked = props.booking?.passengers.find(
            (passenger) => passenger.passenger_category_id === category.id,
        );

        return {
            passenger_category_id: category.id,
            booked_count: booked?.booked_count ?? 0,
        };
    }),
    first_name: props.booking?.first_name ?? '',
    last_name: props.booking?.last_name ?? '',
    email: props.booking?.email ?? '',
    telephone: props.booking?.telephone ?? '',
    referral_source: props.booking?.referral_source ?? '',
    street_house_number: props.booking?.street_house_number ?? '',
    postal_code_city: props.booking?.postal_code_city ?? '',
    country: props.booking?.country ?? '',
    special_requests: props.booking?.special_requests ?? '',
    newsletter_consent: props.booking?.newsletter_consent ?? false,
});

/**
 * Initialize cascade filters from an existing booking.
 */
const initializeFromBooking = (): void => {
    if (!props.booking?.boat_id) {
        return;
    }

    const boat = props.boats.find((item) => item.id === props.booking?.boat_id);

    if (!boat) {
        return;
    }

    selectedBoatTypeId.value = boat.boat_type_id;

    const departure = props.departures.find(
        (item) => item.id === props.booking?.departure_id,
    );

    if (departure) {
        selectedDate.value = departure.departure_date;
    }
};

initializeFromBooking();

const filteredBoats = computed(() =>
    props.boats.filter(
        (boat) =>
            selectedBoatTypeId.value === 0 ||
            boat.boat_type_id === selectedBoatTypeId.value,
    ),
);

const boatDepartures = computed(() =>
    props.departures.filter(
        (departure) => departure.boat_id === selectedBoatId.value,
    ),
);

const availableDates = computed(() =>
    [
        ...new Set(
            boatDepartures.value.map((departure) => departure.departure_date),
        ),
    ].sort(),
);

const availableTimes = computed(() =>
    boatDepartures.value
        .filter((departure) => departure.departure_date === selectedDate.value)
        .map((departure) => ({
            id: departure.id,
            label: `${departure.departure_time} - ${departure.arrival_time} · ${departure.trip}`,
        })),
);

const selectedDeparture = computed(() =>
    props.departures.find((departure) => departure.id === form.departure_id),
);

/**
 * Price per passenger of a category for the selected departure.
 */
const passengerPrice = (categoryId: number): number =>
    Number(selectedDeparture.value?.prices[categoryId] ?? 0);

const totalAmount = computed(() =>
    form.passengers.reduce(
        (sum, passenger) =>
            sum +
            passenger.booked_count *
                passengerPrice(passenger.passenger_category_id),
        0,
    ),
);

const balanceToPay = computed(() => {
    const total = totalAmount.value;
    const deposit = Number(form.online_deposit || 0);

    return Math.max(total - deposit, 0).toFixed(2);
});

watch(selectedBoatTypeId, () => {
    if (
        selectedBoatId.value &&
        !filteredBoats.value.some((boat) => boat.id === selectedBoatId.value)
    ) {
        selectedBoatId.value = 0;
        form.departure_id = 0;
        selectedDate.value = '';
    }
});

watch(selectedBoatId, () => {
    if (
        !boatDepartures.value.some(
            (departure) => departure.id === form.departure_id,
        )
    ) {
        form.departure_id = 0;
        selectedDate.value = '';
    }
});

watch(selectedDate, () => {
    if (
        !availableTimes.value.some(
            (departure) => departure.id === form.departure_id,
        )
    ) {
        form.departure_id = 0;
    }
});

/**
 * Submit create or update booking form.
 */
const submit = (): void => {
    if (props.booking?.id) {
        form.put(BoatBookingController.update.url(props.booking.id));

        return;
    }

    form.post(BoatBookingController.store.url());
};

const selectClass =
    'border-input bg-background flex h-9 w-full rounded-md border px-3 py-1 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50';
</script>

<template>
    <form class="space-y-8" @submit.prevent="submit">
        <section class="space-y-4">
            <h2 class="text-base font-medium">Trip selection</h2>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="boat_type_id">Boat type</Label>
                    <select
                        id="boat_type_id"
                        v-model.number="selectedBoatTypeId"
                        :class="selectClass"
                    >
                        <option :value="0">All types</option>
                        <option
                            v-for="type in boatTypes"
                            :key="type.id"
                            :value="type.id"
                        >
                            {{ type.name }}
                        </option>
                    </select>
                </div>

                <div class="grid gap-2">
                    <Label for="boat_id">Boat</Label>
                    <select
                        id="boat_id"
                        v-model.number="selectedBoatId"
                        required
                        :class="selectClass"
                    >
                        <option :value="0">Select a boat</option>
                        <option
                            v-for="boat in filteredBoats"
                            :key="boat.id"
                            :value="boat.id"
                        >
                            {{ boat.name }}
                        </option>
                    </select>
                </div>

                <div class="grid gap-2">
                    <Label for="tour_date">Date</Label>
                    <select
                        id="tour_date"
                        v-model="selectedDate"
                        required
                        :disabled="!selectedBoatId"
                        :class="selectClass"
                    >
                        <option value="">Select a date</option>
                        <option
                            v-for="date in availableDates"
                            :key="date"
                            :value="date"
                        >
                            {{ date }}
                        </option>
                    </select>
                </div>

                <div class="grid gap-2">
                    <Label for="departure_id">Time</Label>
                    <select
                        id="departure_id"
                        v-model.number="form.departure_id"
                        required
                        :disabled="!selectedDate"
                        :class="selectClass"
                    >
                        <option :value="0">Select a time</option>
                        <option
                            v-for="departure in availableTimes"
                            :key="departure.id"
                            :value="departure.id"
                        >
                            {{ departure.label }}
                        </option>
                    </select>
                    <InputError :message="form.errors.departure_id" />
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="text-base font-medium">Passengers</h2>

            <div
                v-for="(passenger, index) in form.passengers"
                :key="passenger.passenger_category_id"
                class="grid items-end gap-4 md:grid-cols-4"
            >
                <div class="grid gap-2">
                    <Label>Passenger category</Label>
                    <Input
                        :model-value="
                            passengerCategories.find(
                                (category) =>
                                    category.id ===
                                    passenger.passenger_category_id,
                            )?.name
                        "
                        disabled
                    />
                </div>

                <div class="grid gap-2">
                    <Label :for="`booked_count_${index}`">Passengers</Label>
                    <Input
                        :id="`booked_count_${index}`"
                        v-model.number="passenger.booked_count"
                        type="number"
                        min="0"
                        step="1"
                        required
                    />
                    <InputError
                        :message="
                            form.errors[`passengers.${index}.booked_count`]
                        "
                    />
                </div>

                <div class="grid gap-2">
                    <Label :for="`price_${index}`">Price per passenger</Label>
                    <Input
                        :id="`price_${index}`"
                        :model-value="
                            passengerPrice(
                                passenger.passenger_category_id,
                            ).toFixed(2)
                        "
                        disabled
                    />
                </div>

                <div class="grid gap-2">
                    <Label :for="`amount_${index}`">Amount</Label>
                    <Input
                        :id="`amount_${index}`"
                        :model-value="
                            (
                                passenger.booked_count *
                                passengerPrice(passenger.passenger_category_id)
                            ).toFixed(2)
                        "
                        disabled
                    />
                </div>
            </div>
            <InputError :message="form.errors.passengers" />
        </section>

        <section class="space-y-4">
            <h2 class="text-base font-medium">Amounts</h2>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="grid gap-2">
                    <Label for="total_amount">Total amount</Label>
                    <Input
                        id="total_amount"
                        :model-value="totalAmount.toFixed(2)"
                        type="text"
                        disabled
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="online_deposit">Online deposit</Label>
                    <Input
                        id="online_deposit"
                        v-model="form.online_deposit"
                        type="number"
                        min="0"
                        step="0.01"
                        required
                    />
                    <InputError :message="form.errors.online_deposit" />
                </div>

                <div class="grid gap-2">
                    <Label for="balance_to_pay">Balance to pay</Label>
                    <Input
                        id="balance_to_pay"
                        :model-value="balanceToPay"
                        type="text"
                        disabled
                    />
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="text-base font-medium">Booking contact</h2>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="referral_source"
                        >How did you hear about us</Label
                    >
                    <Input
                        id="referral_source"
                        v-model="form.referral_source"
                    />
                    <InputError :message="form.errors.referral_source" />
                </div>

                <div class="grid gap-2">
                    <Label for="first_name">First name</Label>
                    <Input id="first_name" v-model="form.first_name" required />
                    <InputError :message="form.errors.first_name" />
                </div>

                <div class="grid gap-2">
                    <Label for="last_name">Last name</Label>
                    <Input id="last_name" v-model="form.last_name" required />
                    <InputError :message="form.errors.last_name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email</Label>
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="telephone">Telephone</Label>
                    <Input id="telephone" v-model="form.telephone" required />
                    <InputError :message="form.errors.telephone" />
                </div>

                <div class="grid gap-2">
                    <Label for="street_house_number"
                        >Street and house number</Label
                    >
                    <Input
                        id="street_house_number"
                        v-model="form.street_house_number"
                        required
                    />
                    <InputError :message="form.errors.street_house_number" />
                </div>

                <div class="grid gap-2">
                    <Label for="postal_code_city">Postal code and city</Label>
                    <Input
                        id="postal_code_city"
                        v-model="form.postal_code_city"
                        required
                    />
                    <InputError :message="form.errors.postal_code_city" />
                </div>

                <div class="grid gap-2">
                    <Label for="country">Country</Label>
                    <Input id="country" v-model="form.country" required />
                    <InputError :message="form.errors.country" />
                </div>

                <div class="grid gap-2 md:col-span-2">
                    <Label for="special_requests"
                        >Special requests / allergies</Label
                    >
                    <textarea
                        id="special_requests"
                        v-model="form.special_requests"
                        rows="3"
                        class="flex min-h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    />
                    <InputError :message="form.errors.special_requests" />
                </div>

                <div class="flex items-center gap-2 md:col-span-2">
                    <input
                        id="newsletter_consent"
                        v-model="form.newsletter_consent"
                        type="checkbox"
                        class="size-4 rounded border"
                    />
                    <Label for="newsletter_consent">Newsletter consent</Label>
                </div>
                <InputError :message="form.errors.newsletter_consent" />
            </div>
        </section>

        <div class="flex items-center gap-3">
            <Button type="submit" :disabled="form.processing">
                {{ booking?.id ? 'Update booking' : 'Create booking' }}
            </Button>
            <Button type="button" variant="outline" as-child>
                <Link :href="bookingsIndex()">Cancel</Link>
            </Button>
        </div>
    </form>
</template>
