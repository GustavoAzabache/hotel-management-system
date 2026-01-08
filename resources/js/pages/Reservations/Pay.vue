<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Label } from '@/components/ui/label';
    import { Input } from '@/components/ui/input';
    import { Button } from '@/components/ui/button';
    import { AppPageProps, Reservation } from '@/types';
    import { useForm, usePage } from '@inertiajs/vue3';
    import { computed} from 'vue';


    type ReservationsPageProps = {
        reservation: {
            data: Reservation
        }
        days: number,
        pricePerDay: number,
    }

    const page = usePage<AppPageProps<ReservationsPageProps>>();
    const reservation = page.props.reservation.data;
    const days = computed(() => page.props.days);
    const pricePerDay = computed(() => page.props.pricePerDay);
    const reservationError = computed(() => page.props.errors.reservationPay);

    const form = useForm({
        amount: 0,
    });

    const paidReservation = () => {
        form.put(`/reservations/${reservation.id}/pay`);
    }

    const breadcrumbs = [
        { title: 'Reservations', href: '/reservations' },
        { title: 'Paid', href: '' },
    ]
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance my-6">
            Pay Reservation
        </h1>

        <p v-if="reservationError" class="text-red-500">
            {{ reservationError }}
        </p>

        <div class="rounded-xl border bg-card p-6 shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
                Reservation Details
            </h2>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-muted-foreground">Room Type</p>
                    <p class="font-medium">{{ reservation.room.type }}</p>
                </div>

                <div>
                    <p class="text-muted-foreground">Price per Day</p>
                    <p class="font-medium">
                        {{ pricePerDay }}
                    </p>
                </div>

                <div>
                    <p class="text-muted-foreground">Days</p>
                    <p class="font-medium">{{ days }}</p>
                </div>

                <div>
                    <p class="text-muted-foreground">Total Amount</p>
                    <p class="font-semibold text-lg">
                        {{ reservation.total }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border bg-card p-6 shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
                Payment
            </h2>

            <form @submit.prevent="paidReservation" class="space-y-4">
                <div class="space-y-2">
                    <Label for="amount">
                        Amount to be deposited
                    </Label>
                    <Input
                        id="amount"
                        type="number"
                        v-model="form.amount"
                        placeholder="Enter amount"
                    />
                    <p v-if="form.errors.amount" class="text-sm text-destructive">
                        {{ form.errors.amount }}
                    </p>
                </div>

                <div class="flex justify-end">
                    <Button type="submit" :disabled="form.processing">
                        Pay Reservation
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>