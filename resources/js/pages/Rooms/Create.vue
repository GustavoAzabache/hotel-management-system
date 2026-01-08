<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Label } from '@/components/ui/label';
    import { Input } from '@/components/ui/input';
    import { Button } from '@/components/ui/button';
    import { ref } from 'vue';
    import { router } from '@inertiajs/vue3';

    const ROOM_TYPES = ['NORMAL', 'SUITE'] as const;
    const ROOM_STATUSES = ['AVAILABLE', 'OCCUPIED', 'MAINTENANCE'] as const;

    const form = ref({
        'number': '',
        'type': '',
        'status': '',
    });

    const submit = () => {
        router.post('/rooms', form.value);
    }

    const breadcrumbs = [
        { title: 'Rooms', href: '/rooms' },
        { title: 'Create', href: '' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance mb-6">
            Create Room
        </h1>

        <form @submit.prevent="submit" class="max-w-3xl space-y-8">
            <section class="rounded-lg border bg-card p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <Label for="number">Number</Label>
                        <Input id="number" type="text"
                            v-model="form.number"
                        />
                    </div>

                    <div class="space-y-2">
                        <Label for="type">Type</Label>
                        <select id="type" v-model="form.type">
                            <option 
                                v-for="type in ROOM_TYPES"
                                :key="type"
                                :value="type"
                            >
                                {{ type }}
                            </option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <Label for="status">Status</Label>
                        <select id="status" v-model="form.status">
                            <option
                                v-for="status in ROOM_STATUSES"
                                :key="status"
                                :value="status"
                            >
                                {{ status }}
                            </option>
                        </select>
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <Button type="submit" class="px-8">
                    Create Room
                </Button>
            </div>

        </form>

    </AppLayout>
</template>