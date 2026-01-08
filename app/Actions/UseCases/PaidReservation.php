<?php

namespace App\Actions\UseCases;

use App\Exceptions\InvalidAmountException;
use App\Exceptions\ReservationNotModifiableException;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaidReservation {

    public function execute(Reservation $reservation, int $amount)
    {
        return DB::transaction(function () use ($reservation, $amount) {
            if ($reservation->total != $amount) {
                throw new InvalidAmountException("The input amount isn't enough.");
            }

            if ($reservation->is_paid == true) {
                throw new ReservationNotModifiableException("The reservation has already been paid.");
            }

            $reservation->update([
                'is_paid' => true
            ]);

            Log::channel('domain')->info('Reservation has been paid', [
                'reservation_id' => $reservation->id,
                'client_dni' => $reservation->client->dni,
                'start_date' => $reservation->start_date,
                'end_date' => $reservation->end_date,
                'room' => $reservation->room->number,
                'total' => $reservation->total,
            ]);
        });
    }

}