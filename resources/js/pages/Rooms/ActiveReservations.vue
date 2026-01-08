<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { AppPageProps, Reservation } from '@/types';
    import { usePage } from '@inertiajs/vue3';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
    import { computed } from 'vue';

    type ReservatiosPageProps = {
        reservations: {
            data: Reservation[]
        }
    }

    const page = usePage<AppPageProps<ReservatiosPageProps>>();
    const reservations = computed(() => page.props.reservations.data);

    const breadcrumbs = [
        { title: 'Rooms', href: '/rooms' },
        { title: 'Active Reservations', href: '' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance my-6">
            Active Reservations
        </h1>

        <div class="rounded-lg border bg-card">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Client</TableHead>
                        <TableHead>Room</TableHead>
                        <TableHead>Start Date</TableHead>
                        <TableHead>End Date</TableHead>
                        <TableHead>Total</TableHead>
                        <TableHead>Paid</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="reservation in reservations" :key="reservation.client.id" class="hover:bg-muted/50 transition-colors">
                        <TableCell>{{ reservation.client.name }} {{ reservation.client.last_name }}</TableCell>
                        <TableCell>{{ reservation.room.number }}</TableCell>
                        <TableCell>{{ reservation.start_date }}</TableCell>
                        <TableCell>{{ reservation.end_date }}</TableCell>
                        <TableCell>{{ reservation.total }}</TableCell>
                        <TableCell>
                            <p v-if="reservation.is_paid">
                                YES
                            </p>
                            <p v-else>
                                NO
                            </p>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </AppLayout>
</template>