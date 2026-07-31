<?php

namespace App\Http\Controllers;

use App\Models\PartnerRegistration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        return view('dashboard', [
            'totalRegistrations' => PartnerRegistration::count(),
            'pendingRegistrations' => PartnerRegistration::where('status', 'pending')->count(),
            'approvedRegistrations' => PartnerRegistration::where('status', 'approved')->count(),
            'rejectedRegistrations' => PartnerRegistration::where('status', 'rejected')->count(),
            'recentRegistrations' => PartnerRegistration::latest()->take(5)->get(),
        ]);
    }
}
