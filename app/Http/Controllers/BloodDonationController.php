<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\Donor;
use App\Models\DonorDonation;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodDonationController extends Controller
{

    // public function __construct()
    // {
    //     $this->middleware('auth:hospital');
    // }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function create()
    {
        $hospitals = Hospital::where('is_active', 1)->get();
        return view('hospital.donation', compact(['hospitals']));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'blood_type'     => 'required|string',
            'quantity'       => 'required|integer|min:1',
            'donation_date'  => 'required|date',
            'notes'          => 'nullable|string',
        ]);

        $validated['hospital_id'] = Auth::id();

        Donation::create($validated);

        return redirect()->back()->with('success', 'Blood donation record added successfully.');
    }

    public function donorDonationForm()
    {
        $hospitals = Hospital::orderBy('name')->get();
        $donors = Donor::orderBy('full_name')->get();
        return view('donor.donation', compact(['hospitals', 'donors']));
    }

    public function donorDonationStore(Request $request)
    {
        try {
            $rules = [
                'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
                'donation_date' => 'required|date|after_or_equal:today',
                'notes' => 'nullable|string|max:500',
            ];

            // Require hospital_id only if is_blood_bank is not checked
            if (!$request->has('is_blood_bank')) {
                $rules['hospital_id'] = 'required|exists:hospitals,id';
            }

            $validated = $request->validate($rules);

            DonorDonation::create([
                'is_blood_bank' => $request->has('is_blood_bank'),
                'hospital_id' => $request->input('hospital_id'),
                'blood_type' => $validated['blood_type'],
                'donation_date' => $validated['donation_date'],
                'notes' => $validated['notes'],
            ]);

            return redirect()->back()->with('success', 'Donor Blood donation recorded successfully.');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while processing your donation. Please try again.');
        }
    }
}
