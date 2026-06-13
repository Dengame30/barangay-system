<?php

namespace App\Http\Controllers;

use App\Models\Blotter;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;

class BlotterController extends Controller
{
    public function index()
    {
        $blotter = Blotter::with('complainant', 'respondent', 'officer')
            ->latest()
            ->paginate(15);

        return view('blotter.index', compact('blotter'));
    }

    public function create()
    {
        $residents = Resident::all();
        $officers = User::where('role', '!=', 'captain')->get();
        return view('blotter.create', compact('residents', 'officers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'complainant_id' => 'required|exists:residents,id',
            'respondent_id' => 'nullable|exists:residents,id',
            'incident_type' => 'required|string|max:255',
            'description' => 'required|string',
            'incident_date' => 'required|date',
        ]);

        $validated['status'] = 'open';

        Blotter::create($validated);

        return redirect()->route('blotter.index')
            ->with('success', 'Blotter record filed successfully!');
    }

    public function show(Blotter $blotter)
    {
        $blotter->load('complainant', 'respondent', 'officer');
        return view('blotter.show', compact('blotter'));
    }

    public function edit(Blotter $blotter)
    {
        $residents = Resident::all();
        $officers = User::where('role', '!=', 'captain')->get();
        return view('blotter.edit', compact('blotter', 'residents', 'officers'));
    }

    public function update(Request $request, Blotter $blotter)
    {
        $this->authorize('update', $blotter);

        $validated = $request->validate([
            'complainant_id' => 'required|exists:residents,id',
            'respondent_id' => 'nullable|exists:residents,id',
            'incident_type' => 'required|string|max:255',
            'description' => 'required|string',
            'incident_date' => 'required|date',
            'status' => 'required|in:open,ongoing,resolved,closed',
            'officer_id' => 'nullable|exists:users,id',
        ]);

        $blotter->update($validated);

        return redirect()->route('blotter.show', $blotter)
            ->with('success', 'Blotter record updated!');
    }

    public function updateStatus(Request $request, Blotter $blotter)
    {
        $this->authorize('update', $blotter);

        $validated = $request->validate([
            'status' => 'required|in:open,ongoing,resolved,closed',
        ]);

        $blotter->update([
            'status' => $validated['status'],
            'officer_id' => auth()->id(),
        ]);

        return redirect()->route('blotter.show', $blotter)
            ->with('success', 'Status updated!');
    }

    public function destroy(Blotter $blotter)
    {
        $this->authorize('delete', $blotter);

        $blotter->delete();

        return redirect()->route('blotter.index')
            ->with('success', 'Blotter record deleted!');
    }
}