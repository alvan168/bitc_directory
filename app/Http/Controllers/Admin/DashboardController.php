<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending' => Company::pending()->count(),
            'approved' => Company::approved()->count(),
            'rejected' => Company::rejected()->count(),
            'total' => Company::count(),
            'total_users' => User::where('role', 'user')->count(),
        ];

        $recentCompanies = Company::with('user')
            ->latest()
            ->take(5)
            ->get();

        $pendingCompanies = Company::pending()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCompanies', 'pendingCompanies'));
    }
}