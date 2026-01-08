<?php

namespace App\Actions\UseCases;

use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeleteReservation
{
    public function __construct(
        private ReservationService $reservationService,
    ) {}

    public function execute (Reservation $reservation)
    {
        return DB::transaction(function () use ($reservation) {
            $this->reservationService->assertReservationCanBeDeleted($reservation);
            $room = Room::findOrFail($reservation->room_id);
            $room->update([
                'status' => 'AVAILABLE'
            ]);

            $reservation->delete();

            Log::channel('domain')->info('Reservation deleted', [
                'reservation_id' => $reservation->id,
            ]);
        });
    }
}