<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodInventory extends Model
{
    protected $fillable = [
        'blood_type',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'float',
    ];
}
