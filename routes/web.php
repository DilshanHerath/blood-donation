<?php

use App\Http\Controllers\BloodDonationController;
use App\Http\Controllers\HospitalAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('hospital.register');
});


Route::get('/hospital/register', [HospitalAuthController::class, 'showRegistrationForm'])->name('hospital.register');
Route::post('/hospital/register', [HospitalAuthController::class, 'register'])->name('hospital.register.store');


// Route::middleware(['auth:hospital'])->group(function () {
//     Route::get('/blood-donations/create', [BloodDonationController::class, 'create'])->name('blood-donations.create');
//     Route::post('/blood-donations', [BloodDonationController::class, 'store'])->name('blood-donations.store');
// });
Route::get('/blood-donations/create', [BloodDonationController::class, 'create'])->name('blood-donations.create');
Route::post('/blood-donations', [BloodDonationController::class, 'store'])->name('blood-donations.store');
