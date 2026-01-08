<?php

namespace App\Services;

use App\Exceptions\ReservationNotModifiableException;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;

class ReservationService
{
    public function calculateDays(string $start, string $end)
    {
        $startDate = Carbon::parse($start)->startOfDay();
        $endDate = Carbon::parse($end)->startOfDay();

        return $startDate->diffInDays($endDate, true);
    }

    public function calculateTotal(Room $room, Carbon $start, Carbon $end): float
    {
        $priceForDay = $room->type === 'NORMAL' ? 150.0 : 450.0;
        $days = $start->diffInDays($end);

        return $priceForDay * $days;
    }

    public function assertReservationCanBeDeleted(Reservation $reservation)
    {
        if ($reservation->is_paid) {
            throw new ReservationNotModifiableException("The paid reservations cannot be deleted.");
        }
        
        $now = Carbon::now()->startOfDay();

        if ($reservation->start_date <= $now && $now <= $reservation->end_date) {
            throw new ReservationNotModifiableException('The reservation is in progress.');
        }

        if ($reservation->end_date <= $now) {
            throw new ReservationNotModifiableException('The reservation already has ended.');
        }
    }

    public function assertReservationCanBeUpdated(Reservation $reservation)
    {
        $now = Carbon::now()->startOfDay();

        // Case 1: Reservation Ended
        if ($reservation->end_date <= $now) {
            throw new ReservationNotModifiableException("The reservation already has ended.");
        }

        // Case 2: Reservation is paid
        if ($reservation->is_paid) {
            throw new ReservationNotModifiableException("The reservation already has paid.");
        }

        // Case 3: Reservation in progress
        if ($reservation->start_date <= $now && $now < $reservation->end_date) {
            throw new ReservationNotModifiableException("The reservation is in progress.");
        }
    }

}