<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_date', 'end_date', 'total', 'is_paid', 'client_id', 'room_id'
    ];

    public function client ()
    {
        return $this->belongsTo(Client::class);
    }

    public function room ()
    {
        return $this->belongsTo(Room::class);
    }
}
