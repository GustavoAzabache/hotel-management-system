<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { AppPageProps, Client } from '@/types';
    import { usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { SquareArrowOutUpRight } from 'lucide-vue-next';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
    import { Link } from '@inertiajs/vue3';

    type ClientsPageProps = {
        clients: {
            data: Client[]
        }
    }

    const page = usePage<AppPageProps<ClientsPageProps>>();
    const clients = computed(() => page.props.clients.data);

    const breadcrumbs = [
        { title: 'Clients', href: '/clients' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance mb-6">
            Clients
        </h1>

        <div class="rounded-lg border bg-card">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Name</TableHead>
                        <TableHead>Last Name</TableHead>
                        <TableHead>DNI</TableHead>
                        <TableHead class="text-center">
                            More Details
                        </TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow v-for="client in clients" :key="client.id" class="hover:bg-muted/50 transition-colors">
                        <TableCell class="font-medium">
                            {{ client.name }}
                        </TableCell>

                        <TableCell>
                            {{ client.last_name }}
                        </TableCell>

                        <TableCell class="text-muted-foreground">
                            {{ client.dni }}
                        </TableCell>

                        <TableCell class="text-center">
                            <Link
                                :href="`/clients/${client.id}/details`"
                                class="inline-flex items-center justify-center rounded-md p-2 hover:bg-accent transition"
                            >
                                <SquareArrowOutUpRight class="size-4" />
                            </Link>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </AppLayout>
</template>
