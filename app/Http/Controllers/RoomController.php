<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Http\Resources\ReservationResource;
use App\Http\Resources\RoomResource;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\RoomService;
use Carbon\Carbon;
use Inertia\Inertia;

class RoomController extends Controller
{

    public function __construct(
        private RoomService $roomService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::all();

        return Inertia::render('Rooms/Index', [
            'rooms' => RoomResource::collection($rooms)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Rooms/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoomRequest $request)
    {
        $this->roomService->storeRoom($request->validated());

        return redirect()->route('rooms.index')
                ->with('success', 'The room created successfully');
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $room = Room::findOrFail($id);
            $this->roomService->assertRoomIsReserved($id);

            return Inertia::render('Rooms/Edit', [
                'room' => RoomResource::make($room)
            ]);
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['roomError' => $th->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoomRequest $request, string $id)
    {
        try {
            $this->roomService->updateRoom($request->validated(), $id);

            return redirect()->route('rooms.index')
                    ->with('success', 'The room has been updated succesfully.');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['roomUpdate' => $th->getMessage()])
                    ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->roomService->destroyRoom($id);

            return redirect()->route('rooms.index')
                    ->with('success', 'The room has been deleted successfully');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['roomError' => $th->getMessage()]);
        }
    }

    public function reservations(string $id)
    {
        $now = Carbon::now()->startOfDay();

        $reservations = Reservation::with(['client', 'room'])
                                    ->where('room_id', $id)
                                    ->where('start_date', '>=', $now)
                                    ->get();

        return Inertia::render('Rooms/ActiveReservations', [
            'reservations' => ReservationResource::collection($reservations),
        ]);
    }
}
