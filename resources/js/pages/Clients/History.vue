<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { AppPageProps, Client, Reservation } from '@/types';
    import { usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

    type ReservationsPageProps = {
        client: {
            data: Client
        },
        reservations: {
            data: Reservation[]
        }
    }

    const page = usePage<AppPageProps<ReservationsPageProps>>();
    const client = page.props.client.data;
    const reservations = computed(() => page.props.reservations.data);

    const breadcrumbs = [
        { title: 'Clients', href: '/clients' },
        { title: 'Details', href: `/clients/${client.id}/details` },
        { title: 'Reservations History', href: '' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance mb-6">
            Reservations History
        </h1>

        <div class="rounded-lg border bg-card">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Room</TableHead>
                        <TableHead>Start Date</TableHead>
                        <TableHead>End Date</TableHead>
                        <TableHead>Total</TableHead>
                        <TableHead>Paid</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="reservation in reservations" :key="reservation.id" class="hover:bg-muted/50 transition-colors">
                        <TableCell>{{ reservation.room.number }}</TableCell>
                        <TableCell>{{ reservation.start_date }}</TableCell>
                        <TableCell>{{ reservation.end_date }}</TableCell>
                        <TableCell>{{ reservation.total }}</TableCell>
                        <TableCell>
                            <p v-if="reservation.is_paid == false">
                                NO
                            </p>
                            <p v-else>
                                YES
                            </p>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </AppLayout>
</template>