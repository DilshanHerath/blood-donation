<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    protected $fillable = [
        'hospital_id',
        'blood_type',
        'quantity',
        'status',
        'request_date',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'float',
        'request_date' => 'date',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
