<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\Household;
use App\Models\Certificate;
use App\Models\Blotter;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_residents' => Resident::count(),
            'total_households' => Household::count(),
            'pending_certificates' => Certificate::where('status', 'pending')->count(),
            'open_blotter' => Blotter::where('status', 'open')->count(),
        ];

        $recent_certificates = Certificate::with('resident')
            ->latest()
            ->limit(5)
            ->get();

        $recent_blotter = Blotter::with('complainant', 'respondent')
            ->latest()
            ->limit(5)
            ->get();

        $certificate_stats = Certificate::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        $blotter_stats = Blotter::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        return view('dashboard', compact(
            'stats',
            'recent_certificates',
            'recent_blotter',
            'certificate_stats',
            'blotter_stats'
        ));
    }
}