<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::post('reservations', [ReservationController::class, 'store']);
Route::get('reservations/create', [ReservationController::class, 'create']);
Route::put('reservations/{id}', [ReservationController::class, 'update']);
Route::delete('reservations/{id}', [ReservationController::class, 'destroy']);
Route::get('reservations/{id}/edit', [ReservationController::class, 'edit']);
Route::get('reservations/{id}/pay', [ReservationController::class, 'payForm']);
Route::put('reservations/{id}/pay', [ReservationController::class, 'pay']);

Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
Route::get('clients/{id}/edit', [ClientController:: class, 'edit'])->name('clients.edit');
Route::get('clients/{id}/details', [ClientController:: class, 'details'])->name('clients.details');
Route::get('clients/{id}/reservations', [ClientController:: class, 'reservations'])->name('clients.reservations');
Route::put('clients/{id}', [ClientController:: class, 'update'])->name('clients.update');

Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('rooms/create', [RoomController::class, 'create']);
Route::post('rooms', [RoomController::class, 'store']);
Route::get('rooms/{id}/edit', [RoomController::class, 'edit']);
Route::get('rooms/{id}/reservations', [RoomController::class, 'reservations']);
Route::put('rooms/{id}', [RoomController::class, 'update']);
Route::delete('rooms/{id}', [RoomController::class, 'destroy']);

require __DIR__.'/settings.php';
