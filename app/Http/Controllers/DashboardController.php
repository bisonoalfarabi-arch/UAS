<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rental;
use App\Models\Equipment;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return redirect()->route('login');
            }
            
            // Statistics
            $stats = [
                'totalRentals' => Rental::where('user_id', $user->id)->count(),
                'activeRentals' => Rental::where('user_id', $user->id)
                    ->where('status', 'active')->count(),
                'pendingRentals' => Rental::where('user_id', $user->id)
                    ->where('status', 'pending')->count(),
                'completedRentals' => Rental::where('user_id', $user->id)
                    ->where('status', 'completed')->count(),
                'totalSpent' => Rental::where('user_id', $user->id)
                    ->where('status', 'completed')->sum('total_price') ?? 0,
            ];
            
            // Recent rentals
            $recentRentals = Rental::with('equipment')
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
            
            // Recommended equipment
            $recommendedEquipment = Equipment::where('stock', '>', 0)
                ->inRandomOrder()
                ->take(3)
                ->get();
            
            return view('dashboard', compact('stats', 'recentRentals', 'recommendedEquipment'));
            
        } catch (\Exception $e) {
            // Fallback jika ada error
            return view('dashboard', [
                'stats' => [
                    'totalRentals' => 0,
                    'activeRentals' => 0,
                    'pendingRentals' => 0,
                    'completedRentals' => 0,
                    'totalSpent' => 0,
                ],
                'recentRentals' => collect([]),
                'recommendedEquipment' => collect([]),
            ]);
        }
    }
}