<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import BoatBookingController from '@/actions/App/Modules/Booking/Http/Controllers/BoatBookingController';
import StatusBadge from '@/components/StatusBadge.vue';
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
import { create, edit, index as bookingsIndex, show } from '@/routes/bookings';

defineProps<{
    bookings: Array<{
        id: number;
        booking_number: string;
        boat: string | null;
        provider: string | null;
        status: { name: string; slug: string } | null;
        start_date: string;
        start_time: string;
        total_amount: string;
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
            { key: 'status', label: 'Status' },
            { key: 'start_date', label: 'Date' },
            { key: 'start_time', label: 'Time' },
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

        <template #cell-booking_number="{ row, value }">
            <Link
                :href="show(Number(row.id))"
                class="font-medium underline-offset-4 hover:underline"
            >
                {{ value }}
            </Link>
        </template>

        <template #cell-status="{ value }">
            <StatusBadge
                v-if="value"
                :status="(value as { slug: string }).slug"
                :label="(value as { name: string }).name"
            />
            <span v-else>—</span>
        </template>

        <template #row-actions="{ row }">
            <div class="flex items-center justify-end gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link :href="show(Number(row.id))">View</Link>
                </Button>
                <Button variant="outline" size="sm" as-child>
                    <Link :href="edit(Number(row.id))">Edit</Link>
                </Button>

                <Dialog>
                    <DialogTrigger as-child>
                        <Button variant="destructive" size="sm">
                            Delete
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="
                                BoatBookingController.destroy.form(
                                    Number(row.id),
                                )
                            "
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
                                    <Button type="button" variant="outline">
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
