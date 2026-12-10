
<script setup lang="ts">
import BookingActionAccordion from '@/theme/components/booking/BookingActionAccordion.vue'

defineProps<{
    booking: {
        reference: string
        guest: {
            firstName: string
            lastName: string
            email: string
            phone: string
        }
        experience: {
            name: string
            operator: string
            departure: string
            ticketCount: number
        }
        payment: {
            total: number
            deposit: number
            balance: number
            status: string
        }
        boarding: {
            status: string
            checkedInAt: string | null
            ticketStatus: string
        }
        passengers: {
            adults: number
            children: number
        }
    }
}>()
</script>

<template>
    <section aria-labelledby="booking-actions-heading">
        <h2 id="booking-actions-heading" class="h5 mb-3">
            Booking actions
        </h2>

        <BookingActionAccordion
            title="Edit guest contact details"
            icon="ri-edit-line"
        >
            <p>Booking reference: {{ booking.reference }}</p>
            <p>Guest: {{ booking.guest.firstName }} {{ booking.guest.lastName }}</p>
        </BookingActionAccordion>

        <BookingActionAccordion
            title="Move booking to another departure"
            icon="ri-calendar-event-line"
        >
            <p>Current departure: {{ booking.experience.departure }}</p>
        </BookingActionAccordion>

        <BookingActionAccordion
            title="Resend first / second confirmation"
            icon="ri-mail-line"
        >
            <p>Guest email: {{ booking.guest.email }}</p>
        </BookingActionAccordion>

        <BookingActionAccordion
            title="Resend operator booking email"
            icon="ri-send-plane-line"
        >
            <p>Operator: {{ booking.experience.operator }}</p>
        </BookingActionAccordion>

        <BookingActionAccordion
            title="Add internal notes"
            icon="ri-sticky-note-line"
        >
            <p>Booking reference: {{ booking.reference }}</p>
        </BookingActionAccordion>

        <BookingActionAccordion
            title="Undo check-in"
            icon="ri-arrow-go-back-line"
        >
            <p>Boarding status: {{ booking.boarding.status }}</p>
        </BookingActionAccordion>

        <BookingActionAccordion
            title="Cancel booking and process refund"
            icon="ri-close-circle-line"
        >
            <p>Booking amount: €{{ booking.payment.total }}</p>
        </BookingActionAccordion>
    </section>
</template>
