<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rental;
use App\Models\Equipment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalRentals' => Rental::count(),
            'totalEquipment' => Equipment::count(),
            'activeRentals' => Rental::where('status', 'active')->count(),
            'pendingRentals' => Rental::where('status', 'pending')->count(),
            'totalRevenue' => Rental::where('status', 'completed')->sum('total_price'),
        ];
        
        $recentRentals = Rental::with(['user', 'equipment'])
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.dashboard', compact('stats', 'recentRentals'));
    }
    
    public function reports()
    {
        return view('admin.reports');
    }
    
    public function rentalReport()
    {
        return view('admin.reports.rentals');
    }
    
    public function revenueReport()
    {
        return view('admin.reports.revenue');
    }
}