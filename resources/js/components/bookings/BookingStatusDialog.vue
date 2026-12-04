<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import BoatBookingController from '@/actions/App/Modules/Booking/Http/Controllers/BoatBookingController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type StatusOption = { id: number; name: string; slug: string };

const props = defineProps<{
    bookingId: number;
    statuses: StatusOption[];
    currentStatusId: number | null;
    notes: string | null;
    onlineDeposit: string;
    presetSlug?: string | null;
}>();

const open = defineModel<boolean>('open', { required: true });

const form = useForm<{
    booking_status_id: number;
    notes: string;
    refunded_amount: string;
}>({
    booking_status_id: props.currentStatusId ?? 0,
    notes: props.notes ?? '',
    refunded_amount: '',
});

const isRefund = computed<boolean>(
    () =>
        props.statuses.find((status) => status.id === form.booking_status_id)
            ?.slug === 'refunded',
);

/**
 * Reset the form each time the dialog opens, preselecting the preset status when given.
 */
watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    const preset = props.statuses.find(
        (status) => status.slug === props.presetSlug,
    );

    form.reset();
    form.clearErrors();
    form.booking_status_id = preset?.id ?? props.currentStatusId ?? 0;
    form.notes = props.notes ?? '';
    form.refunded_amount =
        preset?.slug === 'refunded' ? props.onlineDeposit : '';
});

/**
 * Submit the status change and close the dialog on success.
 */
const submit = (): void => {
    form.patch(BoatBookingController.updateStatus.url(props.bookingId), {
        preserveScroll: true,
        onSuccess: () => {
            open.value = false;
        },
    });
};

const selectClass =
    'border-input bg-background flex h-9 w-full rounded-md border px-3 py-1 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50';
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent>
            <form class="space-y-6" @submit.prevent="submit">
                <DialogHeader class="space-y-3">
                    <DialogTitle>Update booking status</DialogTitle>
                    <DialogDescription>
                        Cancelling or refunding records the date automatically.
                        Moving back to another status clears those details.
                    </DialogDescription>
                </DialogHeader>

                <div class="grid gap-4">
                    <div class="grid gap-2">
                        <Label for="booking_status_id">Status</Label>
                        <select
                            id="booking_status_id"
                            v-model.number="form.booking_status_id"
                            required
                            :class="selectClass"
                        >
                            <option
                                v-for="status in statuses"
                                :key="status.id"
                                :value="status.id"
                            >
                                {{ status.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.booking_status_id" />
                    </div>

                    <div v-if="isRefund" class="grid gap-2">
                        <Label for="refunded_amount">
                            Refunded amount (max {{ onlineDeposit }})
                        </Label>
                        <Input
                            id="refunded_amount"
                            v-model="form.refunded_amount"
                            type="number"
                            min="0"
                            step="0.01"
                            required
                        />
                        <InputError :message="form.errors.refunded_amount" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="status_notes">Notes</Label>
                        <textarea
                            id="status_notes"
                            v-model="form.notes"
                            rows="3"
                            class="flex min-h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                        />
                        <InputError :message="form.errors.notes" />
                    </div>
                </div>

                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button type="button" variant="outline">Cancel</Button>
                    </DialogClose>
                    <Button type="submit" :disabled="form.processing">
                        Save status
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
