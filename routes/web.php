<?php

use App\Http\Controllers\BloodDonationController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\HospitalAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Donor Registration Form
Route::get('/donor/register', [DonorController::class, 'showRegistrationForm'])->name('donor.register');
// Donor Registration Store
Route::post('/donor/register', [DonorController::class, 'store'])->name('donations.store');

Route::get('/donor-blood-donations/create', [BloodDonationController::class, 'donorDonationForm'])->name('donor-blood-donations.create');
Route::post('/donor-blood-donations/store', [BloodDonationController::class, 'donorDonationStore'])->name('donor-blood-donations.store');

// Donor Blood Request Form
Route::get('/donor-blood-request/create', [BloodRequestController::class, 'donorRequestForm'])->name('donor-blood-request.create');
// Donor Blood Request Store
Route::post('/donor-blood-request/store', [BloodRequestController::class, 'donorRequestStore'])->name('donor-blood-request.store');


// Hospital Registration Form
Route::get('/hospital/register', [HospitalAuthController::class, 'showRegistrationForm'])->name('hospital.register');
// Hospital Registration Store
Route::post('/hospital/register', [HospitalAuthController::class, 'register'])->name('hospital.register.store');

// Hospital Blood Donation Form
Route::get('/blood-donations/create', [BloodDonationController::class, 'create'])->name('blood-donations.create');
// Hospital Blood Donation Store
Route::post('/blood-donations', [BloodDonationController::class, 'store'])->name('blood-donations.store');

// Hospital Blood Request Form
Route::get('/blood-request/create', [BloodRequestController::class, 'create'])->name('blood-request.create');
// Hospital Blood Request Store
Route::post('/blood-request', [BloodRequestController::class, 'hospitalStoreBloodRequest'])->name('blood-request.store');
