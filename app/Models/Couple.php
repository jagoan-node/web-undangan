<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Couple extends Model
{
    protected $fillable = [
        'groom_name',
        'groom_father',
        'groom_mother',
        'groom_child_order',
        'groom_photo',
        'bride_name',
        'bride_father',
        'bride_mother',
        'bride_child_order',
        'bride_photo',
    ];
}