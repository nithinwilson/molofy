
<script setup lang="ts">
import BookingActionAccordion from '@/theme/components/booking/BookingActionAccordion.vue'
import EditGuestDetails from '@/pages/booking/partials/actions/EditGuestDetails.vue'
import MoveBooking from '@/pages/booking/partials/actions/MoveBooking.vue'
import AddInternalNotes from '@/pages/booking/partials/actions/AddInternalNotes.vue'
import UndoCheckIn from '@/pages/booking/partials/actions/UndoCheckIn.vue'
import CancelBooking from '@/pages/booking/partials/actions/CancelBooking.vue'


import { ref, onUnmounted } from 'vue'

const toastMessage = ref('')
const showToast = ref(false)

let toastTimer: ReturnType<typeof setTimeout> | undefined

function displayToast(message: string) {
    toastMessage.value = message
    showToast.value = true

    if (toastTimer) {
        clearTimeout(toastTimer)
    }

    toastTimer = setTimeout(() => {
        showToast.value = false
    }, 3000)
}

onUnmounted(() => {
    if (toastTimer) {
        clearTimeout(toastTimer)
    }
})


function resendConfirmation() {
    displayToast('Confirmation email resent successfully.')
}

function resendOperatorEmail() {
    displayToast('Operator booking email resent successfully.')
}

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
    departureDate: string
    departureTime: string
    endTime: string
    adultPrice: number
    childPrice: number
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
        <EditGuestDetails :booking="booking" />
    </BookingActionAccordion>


    <BookingActionAccordion
    title="Move booking to another departure"
    icon="ri-calendar-event-line"
>
    <MoveBooking :booking="booking" />
</BookingActionAccordion>

<!-- Resend first / second confirmation -->
<BookingActionAccordion
    title="Resend first / second confirmation"
    icon="ri-mail-line"
    :expandable="false"
    :on-header-click="resendConfirmation"
/>

<BookingActionAccordion
    title="Resend booking email to operator"
    icon="ri-send-plane-line"
    :expandable="false"
    :on-header-click="resendOperatorEmail"
/>
<BookingActionAccordion
title="Add internal notes"
icon="ri-sticky-note-line"
>
<AddInternalNotes :booking="booking" />
</BookingActionAccordion>

<BookingActionAccordion
title="Cancel check-in"
icon="ri-arrow-go-back-line"
>
<UndoCheckIn :booking="booking" />
</BookingActionAccordion>
<BookingActionAccordion
    title="Cancel booking and process refund"
    icon="ri-close-circle-line"
>
    <CancelBooking :booking="booking" />
</BookingActionAccordion>
<Teleport to="body">
    <div
        v-if="showToast"
        class="booking-toast"
        role="status"
        aria-live="polite"
    >
        {{ toastMessage }}
    </div>
</Teleport>

    </section>
</template>

<style lang="scss">
.booking-toast {
    position: fixed;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 99999;

    padding: 12px 18px;
    border-radius: 8px;

    background: #303944;
    color: #fff;

    font-size: 13px;
    text-align: center;
    white-space: nowrap;

    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
}
</style>
