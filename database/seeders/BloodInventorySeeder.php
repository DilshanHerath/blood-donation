<?php

namespace Database\Seeders;

use App\Models\BloodInventory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BloodInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        foreach ($bloodTypes as $type) {
            BloodInventory::firstOrCreate(
                ['blood_type' => $type],
                ['quantity' => 0]
            );
        }
    }
}
