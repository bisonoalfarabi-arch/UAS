<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // Featured equipment with category relationship
            $featuredEquipment = Equipment::with('category')
                ->where('stock', '>', 0)
                ->latest()
                ->take(6)
                ->get();
            
            // Get all categories
            $categories = Category::all();
            
            // Get statistics for display
            $stats = [
                'totalEquipment' => Equipment::count(),
                'availableEquipment' => Equipment::where('stock', '>', 0)->count(),
                'totalCategories' => Category::count(),
            ];
            
            return view('home', compact('featuredEquipment', 'categories', 'stats'));
            
        } catch (\Exception $e) {
            // Fallback if there's an error
            // Optional: You can remove the log line if not needed
            // \Log::error('HomeController error: ' . $e->getMessage());
            
            return view('home', [
                'featuredEquipment' => collect([]),
                'categories' => collect([]),
                'stats' => [
                    'totalEquipment' => 0,
                    'availableEquipment' => 0,
                    'totalCategories' => 0,
                ]
            ]);
        }
    }
    
    public function about()
    {
        return view('about');
    }
    
    public function contact()
    {
        return view('contact');
    }
    
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string|min:10',
        ]);
        
        return redirect()->route('contact')
            ->with('success', 'Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.');
    }
}