<?php

namespace App\Services;

use App\Exceptions\RoomAlreadyReservedException;
use App\Exceptions\RoomNotAvailableException;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RoomService
{
    public function assertAvailable(Room $room, Carbon $start, Carbon $end)
    {
        // Prove
        if ($room->status === 'MAINTENANCE') {
            throw new RoomNotAvailableException("The room isn't available.");
        }
        
        $existsReservation = Reservation::where('room_id', $room->id)
                                ->where('start_date', '<', $end)
                                ->where('end_date', '>', $start)
                                ->exists();

        if ($existsReservation) {
            throw new RoomAlreadyReservedException('The room already has a reservation for these dates.');
        }
    }

    public function assertRoomIsReserved (string $id)
    {
        $roomIsReserved = Reservation::where('room_id', $id)
                            ->where('end_date', '>=',  Carbon::now())
                            ->exists();
        
        if ($roomIsReserved) {
            throw new RoomAlreadyReservedException('The room is currently reserved.');
        }
    }

    public function storeRoom(array $data)
    {
        $room = Room::create($data);

        Log::channel('domain')->info('Room created', [
            'room_number' => $room->number,
            'type' => $room->type,
        ]);
    }

    public function updateRoom(array $data, string $id)
    {
        $room = Room::findOrFail($id);
        $this->assertRoomIsReserved($id);

        $old = [
            'room_number' => $room->number,
            'status' => $room->status,
            'type' => $room->type,
        ];

        $room->update($data);

        Log::channel('domain')->info('Room updated', [
            'room_id' => $room->id,
            'old' => $old,
            'new' => [
                'room_number' => $room->number,
                'status' => $room->status,
                'type' => $room->type,
            ]
        ]);
    }

    public function destroyRoom(string $id)
    {
        $room = Room::findOrFail($id);
        $this->assertRoomIsReserved($id);
        $room->delete();

        Log::channel('domain')->warning('Room deleted', [
            'room_id' => $room->id,
            'room_number' => $room->number,
            'type' => $room->type,
        ]);
    }
}