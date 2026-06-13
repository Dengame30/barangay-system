<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\Resident;
use Illuminate\Http\Request;

class HouseholdController extends Controller
{
    public function index()
    {
        $households = Household::with('residents', 'headResident')
            ->paginate(15);

        return view('households.index', compact('households'));
    }

    public function create()
    {
        $residents = Resident::all();
        return view('households.create', compact('residents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string',
            'house_number' => 'nullable|string',
            'head_resident_id' => 'nullable|exists:residents,id',
        ]);

        Household::create($validated);

        return redirect()->route('households.index')
            ->with('success', 'Household added successfully!');
    }

    public function show(Household $household)
    {
        $household->load('residents', 'headResident');
        return view('households.show', compact('household'));
    }

    public function edit(Household $household)
    {
        $residents = Resident::all();
        return view('households.edit', compact('household', 'residents'));
    }

    public function update(Request $request, Household $household)
    {
        $validated = $request->validate([
            'address' => 'required|string',
            'house_number' => 'nullable|string',
            'head_resident_id' => 'nullable|exists:residents,id',
        ]);

        $household->update($validated);

        return redirect()->route('households.show', $household)
            ->with('success', 'Household updated successfully!');
    }

    public function destroy(Household $household)
    {
        $household->delete();

        return redirect()->route('households.index')
            ->with('success', 'Household deleted successfully!');
    }
}