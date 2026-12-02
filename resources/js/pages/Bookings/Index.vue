<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import BookingController from '@/actions/App/Modules/Booking/Http/Controllers/BookingController';
import DataTable from '@/components/data-table/DataTable.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { create, edit, index as bookingsIndex } from '@/routes/bookings';

defineProps<{
    bookings: Array<{
        id: number;
        booking_number: string;
        boat: string | null;
        provider: string | null;
        date: string;
        time: string;
        total_amount: string;
        online_deposit: string;
        balance_to_pay: string;
        contact_name: string;
        contact_email: string | null;
    }>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Bookings',
                href: bookingsIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Bookings" />

    <DataTable
        title="Bookings"
        description="Manage boat bookings"
        :columns="[
            { key: 'booking_number', label: 'Number' },
            { key: 'boat', label: 'Boat' },
            { key: 'provider', label: 'Provider' },
            { key: 'date', label: 'Date' },
            { key: 'time', label: 'Time' },
            { key: 'contact_name', label: 'Contact' },
            { key: 'total_amount', label: 'Total' },
            { key: 'balance_to_pay', label: 'Balance' },
        ]"
        :rows="bookings"
    >
        <template #actions>
            <Button as-child>
                <Link :href="create()">New booking</Link>
            </Button>
        </template>

        <template #row-actions="{ row }">
            <div class="flex items-center justify-end gap-2">
                <Button
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="edit(Number(row.id))">Edit</Link>
                </Button>

                <Dialog>
                    <DialogTrigger as-child>
                        <Button
                            variant="destructive"
                            size="sm"
                        >
                            Delete
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="BookingController.destroy.form(Number(row.id))"
                            class="space-y-6"
                            v-slot="{ processing }"
                        >
                            <DialogHeader class="space-y-3">
                                <DialogTitle>Delete booking?</DialogTitle>
                                <DialogDescription>
                                    This will permanently delete booking
                                    {{ row.booking_number }} and its contact
                                    details.
                                </DialogDescription>
                            </DialogHeader>
                            <DialogFooter class="gap-2">
                                <DialogClose as-child>
                                    <Button
                                        type="button"
                                        variant="outline"
                                    >
                                        Cancel
                                    </Button>
                                </DialogClose>
                                <Button
                                    type="submit"
                                    variant="destructive"
                                    :disabled="processing"
                                >
                                    Delete
                                </Button>
                            </DialogFooter>
                        </Form>
                    </DialogContent>
                </Dialog>
            </div>
        </template>
    </DataTable>
</template>
