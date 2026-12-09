
<script setup lang="ts">
import BookingInfoCard from '@/theme/components/booking/BookingInfoCard.vue'
import BookingInfoRow from '@/theme/components/booking/BookingInfoRow.vue'
// Temporary booking data for UI development.
// Later, this will come from Laravel through Inertia props.

const booking = {
    guest: {
        firstName: 'Anna',
        lastName: 'Müller',
        email: 'anna.mueller@example.com',
        phone: '+49 151 23456789',
    },

    experience: {
        name: 'Sunset Boat Tour',
        operator: 'Molofy Boat Tours',
        departure: '09 December 2026, 16:30',
        ticketCount: 3,
    },

    payment: {
        total: '€150.00',
        deposit: '€50.00',
        balance: '€100.00',
        status: 'Partially paid',
    },

    boarding: {
        status: 'Not checked in',
        checkedInAt: null,
        ticketStatus: 'Issued',
    },
}
</script>

<template>
    <section aria-label="Booking information">
        <div class="row g-3">

            <!-- Guest details -->
            <div class="col-12 col-md-6">
                <BookingInfoCard title="Guest details">
                    <dl class="mb-0">
                        <BookingInfoRow
                            label="First name"
                            :value="booking.guest.firstName"
                        />

                        <BookingInfoRow
                            label="Last name"
                            :value="booking.guest.lastName"
                        />

                        <BookingInfoRow
                            label="Email address"
                            :value="booking.guest.email"
                        />

                        <BookingInfoRow
                            label="Mobile number"
                            :value="booking.guest.phone"
                        />
                    </dl>
                </BookingInfoCard>
            </div>

            <!-- Experience details -->
            <div class="col-12 col-md-6">
                <BookingInfoCard title="Experience details">
                    <dl class="mb-0">
                        <BookingInfoRow
                            label="Experience"
                            :value="booking.experience.name"
                        />

                        <BookingInfoRow
                            label="Operator"
                            :value="booking.experience.operator"
                        />

                        <BookingInfoRow
                            label="Departure"
                            :value="booking.experience.departure"
                        />

                        <BookingInfoRow
                            label="Total tickets"
                            :value="booking.experience.ticketCount"
                        />
                    </dl>
                </BookingInfoCard>
            </div>

            <!-- Payment details -->
            <div class="col-12 col-md-6">
                <BookingInfoCard title="Payment details">
                    <dl class="mb-0">
                        <BookingInfoRow
                            label="Total amount"
                            :value="booking.payment.total"
                        />

                        <BookingInfoRow
                            label="Deposit paid"
                            :value="booking.payment.deposit"
                        />

                        <BookingInfoRow
                            label="Balance payable"
                            :value="booking.payment.balance"
                        />

                        <BookingInfoRow
                            label="Payment status"
                            :value="booking.payment.status"
                        />
                    </dl>
                </BookingInfoCard>
            </div>

            <!-- Boarding details -->
            <div class="col-12 col-md-6">
                <BookingInfoCard title="Boarding details">
                    <dl class="mb-0">
                        <BookingInfoRow
                            label="Boarding status"
                            :value="booking.boarding.status"
                        />

                        <BookingInfoRow
                            label="Checked in at"
                            :value="booking.boarding.checkedInAt"
                        />

                        <BookingInfoRow
                            label="Ticket status"
                            :value="booking.boarding.ticketStatus"
                        />
                    </dl>
                </BookingInfoCard>
            </div>

        </div>
    </section>
</template>
