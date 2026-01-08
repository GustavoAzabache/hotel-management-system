<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { dashboard } from '@/routes';
    import { AppPageProps, Reservation, type BreadcrumbItem } from '@/types';
    import { Head, usePage } from '@inertiajs/vue3';
    import PlaceholderPattern from '../components/PlaceholderPattern.vue';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
    import { computed } from 'vue';

    type DashboardPagePros = {
        todayMakeReservations: {
            data: Reservation[],
        }
        todayEndReservations: {
            data: Reservation[],
        }
        roomStats: {
            available: number,
            occupied: number,
            maintenance: number,
        }
        upcomingReservations: {
            data: Reservation[],
        }
    }
    
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Dashboard',
            href: dashboard().url,
        },
    ];    

    const page = usePage<AppPageProps<DashboardPagePros>>();
    const todayMakeReservations = computed(() => page.props.todayMakeReservations.data);
    const todayEndReservations = computed(() => page.props.todayEndReservations.data);
    const roomStats = computed(() => page.props.roomStats);
    const upcomingReservations = computed(() => page.props.upcomingReservations.data);

</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <h1>Reservations Made Today</h1>
                
                    <Table> 
                        <TableHeader>
                            <TableRow>
                                <TableHead>Client</TableHead>
                                <TableHead>Room</TableHead>
                                <TableHead>Total</TableHead>
                                <TableHead>Paid</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="reservation in todayMakeReservations" :key="reservation.id" class="hover:bg-muted/50 transition-colors">
                                <TableCell>{{ reservation.client.name }} {{ reservation.client.last_name }}</TableCell>
                                <TableCell>{{ reservation.room.number }}</TableCell>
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
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <h1>Reservations End Today</h1>
                
                    <Table> 
                        <TableHeader>
                            <TableRow>
                                <TableHead>Client</TableHead>
                                <TableHead>Room</TableHead>
                                <TableHead>Total</TableHead>
                                <TableHead>Paid</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="reservation in todayEndReservations" :key="reservation.id" class="hover:bg-muted/50 transition-colors">
                                <TableCell>{{ reservation.client.name }} {{ reservation.client.last_name }}</TableCell>
                                <TableCell>{{ reservation.room.number }}</TableCell>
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
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <h1>Room Stats</h1>
                    <Table> 
                        <TableHeader>
                            <TableRow>
                                <TableHead>Room Type</TableHead>
                                <TableHead>Count</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow>
                                <TableCell>Available</TableCell>
                                <TableCell>{{ roomStats.available }}</TableCell>
                            </TableRow>
                            <TableRow>
                                <TableCell>Occupied</TableCell>
                                <TableCell>{{ roomStats.occupied }}</TableCell>
                            </TableRow>
                            <TableRow>
                                <TableCell>Maintenance</TableCell>
                                <TableCell>{{ roomStats.maintenance }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>
            <div
                class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border"
            >
                <h1>Upcoming Reservations</h1>
                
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
                        <TableRow v-for="reservation in upcomingReservations" :key="reservation.id" class="hover:bg-muted/50 transition-colors">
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
        </div>
    </AppLayout>
</template>
