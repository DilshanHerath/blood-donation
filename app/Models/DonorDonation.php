<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorDonation extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_blood_bank',
        'hospital_id',
        'blood_type',
        'donation_date',
        'notes',
    ];

    /**
     * Get the hospital associated with the donation.
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
