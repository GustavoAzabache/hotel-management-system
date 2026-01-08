<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { AppPageProps, Room } from '@/types';
    import { router, usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { Pencil, Trash, Eye } from 'lucide-vue-next';
    import { Link } from '@inertiajs/vue3';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
    import { Button } from '@/components/ui/button';

    type RoomsPageProps = {
        rooms: {
            data: Room[]
        }
    }

    const page = usePage<AppPageProps<RoomsPageProps>>();
    const rooms = computed(() => page.props.rooms.data);
    const roomError = computed(() => page.props.errors.roomError);

    const deleteRoom = (id: number) => {
        router.delete(`/rooms/${id}`);
    }

    const breadcrumbs = [
        { title: 'Rooms', href: '' },
    ]

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <h1 class="scroll-m-20 text-4xl font-extrabold tracking-tight text-balance my-6">
            Rooms
        </h1>

        <p v-if="roomError" class="text-red-500">
            {{ roomError }}
        </p>

        <Button as-child class="w-fit self-start mb-4">
            <Link href="/rooms/create">
            Create Room
            </Link>
        </Button>

        <div class="rounded-lg border bg-card">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Number</TableHead>
                        <TableHead>Type</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead>Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="room in rooms"  :key="room.id" class="hover:bg-muted/50 transition-colors">
                        <TableCell>{{ room.number }}</TableCell>
                        <TableCell>{{ room.type }}</TableCell>
                        <TableCell>{{ room.status }}</TableCell>
                        <TableCell>
                            <div class="flex items-center gap-1">
                                <Link :href="`/rooms/${room.id}/reservations`">
                                    <Eye />
                                </Link>
                                <Link :href="`/rooms/${room.id}/edit`">
                                    <Pencil />
                                </Link>
                                <Button
                                    variant="ghost"
                                    @click="deleteRoom(room.id)"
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