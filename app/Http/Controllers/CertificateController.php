<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Resident;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with('resident', 'processedByUser')
            ->latest()
            ->paginate(15);

        return view('certificates.index', compact('certificates'));
    }

    public function create()
    {
        $residents = Resident::all();
        return view('certificates.create', compact('residents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'type' => 'required|in:clearance,residency,indigency',
            'purpose' => 'nullable|string',
            'amount' => 'nullable|numeric',
        ]);

        $validated['status'] = 'pending';

        Certificate::create($validated);

        return redirect()->route('certificates.index')
            ->with('success', 'Certificate request submitted!');
    }

    public function show(Certificate $certificate)
    {
        $certificate->load('resident', 'processedByUser');
        return view('certificates.show', compact('certificate'));
    }

    public function approve(Certificate $certificate)
    {
        $this->authorize('update', $certificate);

        $certificate->update([
            'status' => 'approved',
            'processed_by' => auth()->id(),
        ]);

        return redirect()->route('certificates.show', $certificate)
            ->with('success', 'Certificate approved!');
    }

    public function release(Certificate $certificate)
    {
        $this->authorize('update', $certificate);

        $certificate->update([
            'status' => 'released',
            'issued_at' => now(),
        ]);

        return redirect()->route('certificates.show', $certificate)
            ->with('success', 'Certificate released!');
    }

    public function destroy(Certificate $certificate)
    {
        $this->authorize('delete', $certificate);

        $certificate->delete();

        return redirect()->route('certificates.index')
            ->with('success', 'Certificate deleted!');
    }
}