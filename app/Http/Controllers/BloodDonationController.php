<?php

namespace App\Http\Controllers;

use App\Models\Donation;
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

    /**
     * Show the form for creating a new resource.
     */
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

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
