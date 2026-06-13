<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\Household;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = Resident::with('household')
            ->paginate(15);

        return view('residents.index', compact('residents'));
    }

    public function create()
    {
        $households = Household::all();
        return view('residents.create', compact('households'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'civil_status' => 'nullable|string',
            'address' => 'required|string',
            'contact_number' => 'nullable|string',
            'household_id' => 'nullable|exists:households,id',
        ]);

        Resident::create($validated);

        return redirect()->route('residents.index')
            ->with('success', 'Resident added successfully!');
    }

    public function show(Resident $resident)
    {
        $resident->load('household', 'certificates', 'complaintsFiled', 'complaintsAgainst');
        return view('residents.show', compact('resident'));
    }

    public function edit(Resident $resident)
    {
        $households = Household::all();
        return view('residents.edit', compact('resident', 'households'));
    }

    public function update(Request $request, Resident $resident)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'civil_status' => 'nullable|string',
            'address' => 'required|string',
            'contact_number' => 'nullable|string',
            'household_id' => 'nullable|exists:households,id',
        ]);

        $resident->update($validated);

        return redirect()->route('residents.show', $resident)
            ->with('success', 'Resident updated successfully!');
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();

        return redirect()->route('residents.index')
            ->with('success', 'Resident archived successfully!');
    }
}