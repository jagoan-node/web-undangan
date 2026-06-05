<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'type',
        'date',
        'venue_name',
        'address',
        'maps_url',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];
}