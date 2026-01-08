<?php

namespace App\Http\Controllers;

use App\Actions\UseCases\DeleteReservation;
use App\Actions\UseCases\MakeReservation;
use App\Actions\UseCases\PaidReservation;
use App\Actions\UseCases\UpdateReservation;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReservationController extends Controller
{
    public function __construct(
        private MakeReservation $makeReservation,
        private UpdateReservation $updateReservation,
        private DeleteReservation $deleteReservation,
        private PaidReservation $paidReservation,
        private ReservationService $reservationService,
    )
    {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Reservation::with(['client', 'room'])
                        -> orderBy('created_at', 'desc')
                        ->get();
        
        return Inertia::render('Reservations/Index', [
            'reservations' => ReservationResource::collection($reservations)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Reservations/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReservationRequest $request)
    {
        try {
            $this->makeReservation->execute($request->validated());

            return redirect()
                    ->route('reservations.index')
                    ->with('success', 'Reservation created successfully');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['reservationStore' => $th->getMessage()])
                    ->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $reservation = Reservation::with(['client', 'room'])->findOrFail($id);
            $this->reservationService->assertReservationCanBeUpdated($reservation);
            
            return Inertia::render('Reservations/Edit', [
                'reservation' => ReservationResource::make($reservation),
            ]);
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['reservationError' => $th->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReservationRequest $request, string $id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $this->updateReservation->execute($reservation, $request->validated());

            return redirect()
                    ->route('reservations.index')
                    ->with('success', 'Reservation updated successfully');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['reservationUpdate' => $th->getMessage()])
                    ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $this->deleteReservation->execute($reservation);

            return redirect()
                    ->route('reservations.index')
                    ->with('success', 'Reservation deleted successfully');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['reservationError' => $th->getMessage()])
                    ->withInput();
        }
    }

    public function payForm(string $id)
    {
        $reservation = Reservation::with(['room'])->findOrFail($id);

        if ($reservation->is_paid == true) {
            return back()
                    ->withErrors(['reservationError' => "The reservation has already been paid."]);
        }

        $days = $this->reservationService->calculateDays($reservation->start_date, $reservation->end_date);
        $pricePerDay = $reservation->room->type === 'NORMAL' ? 150.0 : 450.0;
        
        return Inertia::render('Reservations/Pay', [
            'reservation' => ReservationResource::make($reservation),
            'days' => $days,
            'pricePerDay' => $pricePerDay,
        ]);
    }

    public function pay(string $id, Request $request)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $amount = $request->input('amount');

            $this->paidReservation->execute($reservation, $amount);

            return redirect()
                    ->route('reservations.index')
                    ->with('success', 'Reservation paid successfully');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['reservationPay' => $th->getMessage()])
                    ->withInput();
        }
    }
}
