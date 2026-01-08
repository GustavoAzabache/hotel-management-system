<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { AppPageProps, Reservation } from '@/types';
    import { usePage, Link, router } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { Pencil, Trash } from 'lucide-vue-next';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
    import { Button } from '@/components/ui/button';
    import { DollarSign } from 'lucide-vue-next';

    type ReservationsPageProps = {
        reservations: {
            data: Reservation[]
        }
    }

    const page = usePage<AppPageProps<ReservationsPageProps>>();
    const reservations = computed(() => page.props.reservations.data);
    const reservationError = computed(() => page.props.errors.reservationError);

    const deleteReservation = (id: number) => {
        router.delete(`/reservations/${id}`);
    }

    const breadcrumbs = [
        { title: 'Reservations', href: '/reservations' },
    ]
    
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance my-6">
            Reservations
        </h1>

        <p v-if="reservationError" class="text-red-500">
            {{ reservationError }}
        </p>

        <Button as-child class="w-fit self-start mb-4">
            <Link href="/reservations/create">
                Make a Reservation
            </Link>
        </Button>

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
                        <TableHead>Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="reservation in reservations" :key="reservation.id" class="hover:bg-muted/50 transition-colors">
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
                        <TableCell>
                            <div class="flex items-center gap-1">
                                <Link :href="`reservations/${reservation.id}/pay`">
                                    <DollarSign />
                                </Link>
                                <Link :href="`/reservations/${reservation.id}/edit`">
                                    <Pencil />
                                </Link>
                                <Button
                                    variant="ghost"
                                    @click="deleteReservation(reservation.id)"
                                >
                                    <Trash class="text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </AppLayout>
</template>