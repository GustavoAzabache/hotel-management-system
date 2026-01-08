<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { AppPageProps, Client } from '@/types';
    import { router, useForm, usePage } from '@inertiajs/vue3';
    import { ref } from 'vue';
    import { Label } from '@/components/ui/label';
    import { Input } from '@/components/ui/input';
    import { Button } from '@/components/ui/button';

    type ClientsPageProps = {
        client: {
            data: Client
        }
    }

    const page = usePage<AppPageProps<ClientsPageProps>>();
    const client = page.props.client.data;
    const clientError = page.props.errors.updateClient;

    const form = useForm({
        dni: client.dni,
        name: client.name,
        last_name: client.last_name
    });

    const submit = () => {
        form.put(`/clients/${client.id}`);
    }

    const breadcrumbs = [
        { title: 'Clients', href: '/clients' },
        { title: 'Details', href: `/clients/${client.id}/details` },
        { title: 'Edit', href: '' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance mb-6">
            Edit Client
        </h1>

        <p v-if="clientError" class="text-red-500">
            {{ clientError }}
        </p>

        <form @submit.prevent="submit" class="max-w-3xl space-y-8">

            <section class="rounded-lg border bg-card p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <Label for="dni">DNI</Label>
                        <Input id="dni" type="text"
                            v-model="form.dni"
                        />
                    </div>

                    <div class="space-y-2">
                        <Label for="name">Name</Label>
                        <Input id="name" type="text"
                            v-model="form.name"
                        />
                    </div>
                
                    <div class="space-y-2">
                        <Label for="last_name">Last Name</Label>
                        <Input id="last_name" type="text"
                            v-model="form.last_name"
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