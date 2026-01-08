<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Http\Resources\ReservationResource;
use App\Models\Client;
use App\Models\Reservation;
use App\Services\ClientService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientController extends Controller
{
    public function __construct(
        private ClientService $clientService,
    ){}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();

        return Inertia::render('Clients/Index', [
            'clients' => ClientResource::collection($clients)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $this->clientService->assertHasActiveReservation($id);
        
            $client = Client::findOrFail($id);

            return Inertia::render('Clients/Edit', [
                'client' => ClientResource::make($client)
            ]);
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['editClient' => $th->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, string $id)
    {
        try {
            $this->clientService->updateClient($request->validated(), $id);

            return redirect()->route('clients.index')
                    ->with('success', 'Client info has been updated successfully.');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['updateClient' => $th->getMessage()])
                    ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->clientService->destroyClient($id);

            return redirect()->route('clients.index')
                    ->with('success', 'Client has been deleted successfully.');
        } catch (\Throwable $th) {
            return back()
                    ->withErrors(['deleteClient' => $th->getMessage()])
                    ->withInput();
        }
    }

    public function details(string $id)
    {
        $client = Client::find($id);

        $reservations = Reservation::with('room')
                    ->where('client_id', $client->id)
                    ->orderByDesc('created_at')
                    ->get();

        return Inertia::render('Clients/Details', [
            'client' => ClientResource::make($client),
            'reservations' => ReservationResource::collection($reservations),
        ]);
    }

    public function reservations(string $id)
    {
        $client = Client::find($id);

        $reservations = Reservation::with('room')
                    ->where('client_id', $client->id)
                    ->orderByDesc('created_at')
                    ->get();

        return Inertia::render('Clients/History', [
            'client' => ClientResource::make($client),
            'reservations' => ReservationResource::collection($reservations),
        ]);
    }
}
