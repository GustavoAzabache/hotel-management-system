<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Label } from '@/components/ui/label';
    import { Input } from '@/components/ui/input';
    import { Button } from '@/components/ui/button';
    import { computed, ref } from 'vue';
    import { router, usePage } from '@inertiajs/vue3';

    const form = ref({
        reservation: {
            'start_date': '',
            'end_date': '',
            'room': '',
        },
        client: {
            'dni': '',
            'name': '',
            'last_name': '',
        }
    });

    const submit = () => {
        router.post('/reservations', form.value);
    }

    const page = usePage();
    const reservationError = computed(() => page.props.errors.reservationStore);

    const breadcrumbs = [
        { title: 'Reservations', href: '/reservations' },
        { title: 'Create Reservation', href: '' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance mb-6">
            Create Reservation
        </h1>

        <p v-if="reservationError" class="text-red-500">
            {{ reservationError }}
        </p>

        <form @submit.prevent="submit" class="max-w-3xl space-y-8">
            <section class="rounded-lg border bg-card p-6 space-y-4">
                <h3 class="scroll-m-20 text-2xl font-semibold tracking-tight">
                    Reservation Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <Label for="start_date">Start Date</Label>
                        <Input
                            id="start_date"
                            type="date"
                            v-model="form.reservation.start_date"
                        />
                    </div>

                    <div class="space-y-2">
                        <Label for="end_date">End Date</Label>
                        <Input
                            id="end_date"
                            type="date"
                            v-model="form.reservation.end_date"
                        />
                    </div>

                    <div class="space-y-2">
                        <Label for="room">Room</Label>
                        <Input
                            id="room"
                            type="text"
                            v-model="form.reservation.room"
                            placeholder="Room number"
                        />
                    </div>
                </div>
            </section>

            <section class="rounded-lg border bg-card p-6 space-y-4">
                <h3 class="scroll-m-20 text-2xl font-semibold tracking-tight">
                    Client Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <Label for="dni">DNI</Label>
                        <Input
                            id="dni"
                            type="text"
                            v-model="form.client.dni"
                            placeholder="Document ID"
                        />
                    </div>

                    <div class="space-y-2">
                        <Label for="name">Name</Label>
                        <Input
                            id="name"
                            type="text"
                            v-model="form.client.name"
                        />
                    </div>

                    <div class="space-y-2">
                        <Label for="last_name">Last Name</Label>
                        <Input
                            id="last_name"
                            type="text"
                            v-model="form.client.last_name"
                        />
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <Button type="submit" class="px-8">
                    Save
                </Button>
            </div>
        </form>
    </AppLayout>
</template>
