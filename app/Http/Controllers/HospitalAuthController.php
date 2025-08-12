<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HospitalAuthController extends Controller
{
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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

    public function showRegistrationForm()
    {
        return view('hospitals.register');
    }

    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'           => 'required|string|max:255',
                'address'        => 'nullable|string',
                'phone_number'   => 'nullable|string|max:15',
                'email'          => 'required|email|unique:hospitals,email',
                'contact_person' => 'nullable|string|max:255',
                'license_number' => 'nullable|string|max:255|unique:hospitals,license_number',
                'password'       => 'required|string|min:6',
                'is_active'      => 'boolean',
            ]);
            if (!isset($validated['is_active'])) {
                $validated['is_active'] = true; // Default to true if not provided
            } else {
                $validated['is_active'] = false;
            }

            $validated['password'] = Hash::make($validated['password']);

            Hospital::create($validated);

            return redirect()->route('blood-donations.create')->with('success', 'Hospital registered successfully.');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()]);
        }
    }
}
