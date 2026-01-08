<?php

namespace App\Actions\UseCases;

use App\Exceptions\InvalidDateException;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ClientService;
use App\Services\ReservationService;
use App\Services\RoomService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MakeReservation
{
    public function __construct(
        private RoomService $roomService,
        private ClientService $clientService,
        private ReservationService $reservationService,
    ){}

    /**
     * Execute the Make Reservation use case.
     *
     * @param array{
     *     reservation: array{
     *         start_date: string,
     *         end_date: string,
     *         room: int
     *     },
     *     client: array{
     *         dni: string,
     *         name: string,
     *         last_name: string
     *     }
     * } $data
     *
     * @return mixed
     *
     * @throws \Throwable
     */

    public function execute(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            $now = Carbon::now()->startOfDay();
            $startDate = Carbon::parse($data['reservation']['start_date'])->startOfDay();
            $endDate = Carbon::parse($data['reservation']['end_date'])->startOfDay();
            
            if ($endDate->lessThanOrEqualTo($startDate)) {
                throw new InvalidDateException('End date must be after start date.');
            }
            
            if ($startDate->isBefore($now)) {
                throw new InvalidDateException("Cannot reservation for past dates.");
            }

            $room = Room::where('number', $data['reservation']['room'])->firstOrFail();

            $this->roomService->assertAvailable($room, $startDate, $endDate);

            $client = $this->clientService->upsertClient($data['client']);

            $total = $this->reservationService->calculateTotal($room, $startDate, $endDate);
            
            if ($startDate->isToday()) {
                $room->update([
                    'status' => 'OCCUPIED'
                ]);
            }

            $reservation = Reservation::create([
                'start_date' => $data['reservation']['start_date'],
                'end_date' => $data['reservation']['end_date'],
                'total' => $total,
                'client_id' => $client->id,
                'room_id' => $room->id
            ]);

            Log::channel('domain')->info('Reservation created', [
                'reservation_id' => $reservation->id,
                'room_number' => $room->number,
                'client_dni' => $client->dni,
                'start_date' => $reservation->start_date,
                'end_date' => $reservation->end_date,
            ]);

            return $reservation;
        });
    }
}