<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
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
import { Label } from '@/components/ui/label';

const props = defineProps<{
    bookingId: number;
    statuses: string[];
    currentStatus: string;
    notes: string | null;
    presetStatus?: string | null;
}>();

const open = defineModel<boolean>('open', { required: true });

const form = useForm<{
    status: string;
    notes: string;
}>({
    status: props.currentStatus,
    notes: props.notes ?? '',
});

/**
 * Reset the form each time the dialog opens, preselecting the preset status when given.
 */
watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.reset();
    form.clearErrors();
    form.status = props.presetStatus ?? props.currentStatus;
    form.notes = props.notes ?? '';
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
                        Cancelling or refunding records the cancellation date
                        automatically. Moving back to another status clears it.
                    </DialogDescription>
                </DialogHeader>

                <div class="grid gap-4">
                    <div class="grid gap-2">
                        <Label for="status">Status</Label>
                        <select
                            id="status"
                            v-model="form.status"
                            required
                            :class="selectClass"
                        >
                            <option
                                v-for="status in statuses"
                                :key="status"
                                :value="status"
                                class="capitalize"
                            >
                                {{ status }}
                            </option>
                        </select>
                        <InputError :message="form.errors.status" />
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
