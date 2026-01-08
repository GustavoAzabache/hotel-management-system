<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { AppPageProps, Client, Reservation } from '@/types';
    import { usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { Pencil, Trash, SquareArrowOutUpRight } from 'lucide-vue-next';
    import { Link } from '@inertiajs/vue3';
    import { Button } from '@/components/ui/button';
    import { Table, TableBody, TableCaption, TableCell, TableFooter, TableHead, TableHeader, TableRow } from '@/components/ui/table';

    type ClientsPageProps = {
        client: {
            data: Client,
        }
        reservations: {
            data: Reservation[]
        }
    }

    const page = usePage<AppPageProps<ClientsPageProps>>();
    const client = page.props.client.data;
    const reservations = computed(() => page.props.reservations.data);
    const clientError = computed(() => page.props.errors.editClient);

    const last_reservation = computed(() => {
        return reservations.value[0] ?? null;
    });

    const recent_reservations = computed(() => {
        return reservations.value.slice(0, 5);
    });

    const breadcrumbs = [
        { title: 'Clients', href: '/clients' },
        { title: 'Details', href: '' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance my-4">
            Client Details
        </h1>

        <p v-if="clientError" class="text-red-500">
            {{ clientError }}
        </p>

        <p class="text-lg font-semibold">
            Name: {{ client.name }}
        </p>
        <p class="text-lg font-semibold">
            Last name: {{ client.last_name }}
        </p>
        <p class="text-lg font-semibold">
            DNI: {{ client.dni }}
        </p>

        <Button as-child class="w-fit self-start mt-4">
            <Link :href="`/clients/${client.id}/edit`"
                class="flex items-center gap-1"
            >
                Edit Details <Pencil />
            </Link>
        </Button>

        <h4 class="scroll-m-20 text-xl font-semibold tracking-tight mt-6">
            Last Reservation
        </h4>
        
        <section v-if="last_reservation">
            <p class="text-lg">
                Habitación {{ last_reservation.room.number }} <br>
                {{ last_reservation.start_date }} - {{ last_reservation.end_date }}
            </p>

            <h4 class="scroll-m-20 text-xl font-semibold tracking-tight mt-6">
                Reservations History
            </h4>

            <div class="rounded-lg border bg-card">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Room</TableHead>
                            <TableHead>Start Date</TableHead>
                            <TableHead>End Date</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="reservation in recent_reservations" :key="reservation.id" class="hover:bg-muted/50 transition-colors">
                            <TableCell>{{ reservation.room.number }}</TableCell>
                            <TableCell>{{ reservation.start_date }}</TableCell>
                            <TableCell>{{ reservation.end_date }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <Button as-child class="w-fit self-start mt-4">
                <Link :href="`/clients/${client.id}/reservations`">
                    View All <SquareArrowOutUpRight />
                </Link>
            </Button>

        </section>
        <section v-else>
            <p>The client doesn't have a reservations.</p>
        </section>

    </AppLayout>
</template>