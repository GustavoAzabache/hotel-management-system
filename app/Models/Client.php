<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'last_name', 'dni'
    ];

    public function reservations ()
    {
        return $this->hasOne(Reservation::class);
    }
}
