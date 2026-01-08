<?php

namespace App\Actions\UseCases;

use App\Exceptions\InvalidDateException;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ClientService;
use App\Services\ReservationService;
use App\Services\RoomService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateReservation 
{
    public function __construct(
        private RoomService $roomService,
        private ClientService $clientService,
        private ReservationService $reservationService,
    ){}

    /**
     * Execute the Update Reservation use case.
     *
     * @param Reservation $reservation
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
    public function execute(Reservation $reservation, array $data)
    {
        return DB::transaction(function () use ($reservation, $data) {

            $now = Carbon::now()->startOfDay();
            $startDateOld = $reservation->start_date;
            $endDateOld = $reservation->end_date;
            $startDateNew = Carbon::parse($data['reservation']['start_date'])->startOfDay();
            $endDateNew = Carbon::parse($data['reservation']['end_date'])->startOfDay();
            $roomOld = $reservation->room;
            $roomNew = $reservation->room;
            $clientNew = $reservation->client;
            $totalNew = $reservation->total;

            $this->reservationService->assertReservationCanBeUpdated($reservation);

            if ($endDateNew->lessThanOrEqualTo($startDateNew)) {
                throw new InvalidDateException('End date must be after start date.');
            }
            
            if ($startDateNew->isBefore($now)) {
                throw new InvalidDateException("Cannot reservation for past dates.");
            }

            // Future Reservation and not paid
            if ($now < $reservation->start_date && !$reservation->is_paid) {
                
                $roomNew = Room::where('number', $data['reservation']['room'])
                            ->firstOrFail();
                
                // Change room
                if ($roomOld->id != $roomNew->id) {
                    $this->roomService->assertAvailable($roomNew, $startDateNew, $endDateNew);

                    $roomOld->update([
                        'status' => 'AVAILABLE',
                    ]);
                }

                if ($startDateNew->isToday()) {
                    $roomNew->update([
                        'status' => 'OCCUPIED'
                    ]);
                }

                // Change client
                if ($reservation->client->dni != $data['client']['dni']) {
                    $clientNew = $this->clientService->upsertClient($data['client']);
                }

                // Change date reservation
                if ($reservation->start_date != $data['reservation']['start_date'] || $reservation->end_date != $data['reservation']['end_date']) {
                    $totalNew = $this->reservationService->calculateTotal($roomNew, $startDateNew, $endDateNew);
                }
                
                $reservation->update([
                    'start_date' => $startDateNew,
                    'end_date' => $endDateNew,
                    'total' => $totalNew,
                    'client_id' => $clientNew->id,
                    'room_id' => $roomNew->id,
                ]);

                Log::channel('domain')->info('Reservation updated', [
                    'reservation_id' => $reservation->id,
                    'old' => [
                        'room_number' => $roomOld->number,
                        'start_date' => $startDateOld,
                        'end_date' => $endDateOld,
                    ],
                    'new' => [
                        'room_number' => $roomNew->number,
                        'start_date' => $startDateNew,
                        'end_date' => $endDateNew,
                    ],                    
                    'client_dni' => $reservation->client->dni,                    
                    'new total' => $totalNew
                ]);
            }            

        });
    }
}