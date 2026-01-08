<?php

namespace App\Services;

use App\Exceptions\CannotUpdateClientException;
use App\Models\Client;
use App\Models\Reservation;
use Illuminate\Support\Facades\Log;

class ClientService
{
    public function upsertClient (array $data)
    {
        return Client::updateOrCreate(
            ['dni' => $data['dni']],
            [
                'name' => $data['name'],
                'last_name' => $data['last_name'],
            ]
        );
    }

    public function assertHasActiveReservation (string $id): void
    {
        $hasActiveReservation = Reservation::where('client_id', $id)
                                        ->where('is_paid', '=', false)
                                        ->exists();
        
        if (!$hasActiveReservation) {
            throw new CannotUpdateClientException("This client doesn't have an active reservation. You can't update their data");
        }
    }

    public function updateClient(array $data, string $id)
    {
        $this->assertHasActiveReservation($id);

        $client = Client::findOrFail($id);
        
        $old = [
            'client_name' => $client->name,
            'client_last_name' => $client->last_name,
            'client_dni' => $client->dni,
        ];

        $client->update($data);

        Log::channel('domain')->info('Client info updated', [
            'client_id' => $client->id,
            'old' => $old,
            'new' => [
                'client_name' => $client->name,
                'client_last_name' => $client->last_name,
                'client_dni' => $client->dni,
            ],
        ]);
    }

    public function destroyClient(string $id)
    {
        $this->assertHasActiveReservation($id);

        $client = Client::findOrFail($id);
        $client->delete();

        Log::channel('domain')->info('Client deleted', [
            'client_id' => $client->id,
            'client_name' => $client->name,
            'client_last_name' => $client->last_name,
            'client_dni' => $client->dni,
        ]);
    }
}