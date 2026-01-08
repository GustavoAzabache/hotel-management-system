<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now()->startOfDay();
        
        $todayMakeReservations = Reservation::with(['client', 'room'])
                                            ->whereDate('created_at', Carbon::today())
                                            ->get();

        $todayEndReservations = Reservation::with(['client', 'room'])
                                            ->where('end_date', $now)
                                            ->get();

        $roomStats = [
            'available' => Room::where('status', 'AVAILABLE')->count(),
            'occupied' => Room::where('status', 'OCCUPIED')->count(),
            'maintenance' => Room::where('status', 'MAINTENANCE')->count(),
        ];

        $upcomingReservations = Reservation::with(['client', 'room'])
                                ->whereBetween('start_date', [
                                    Carbon::today()->startOfDay(),
                                    Carbon::today()->addDay(7)->startOfDay()
                                ])
                                ->orderBy('start_date')
                                ->limit(10)
                                ->get();
        
        return Inertia::render('Dashboard', [
            'todayMakeReservations' => ReservationResource::collection($todayMakeReservations),
            'todayEndReservations' => ReservationResource::collection($todayEndReservations),
            'roomStats' => $roomStats,
            'upcomingReservations' => ReservationResource::collection($upcomingReservations),
        ]);
    }
}
