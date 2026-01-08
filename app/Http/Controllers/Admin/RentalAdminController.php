<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Rental::with(['user', 'equipment'])->latest();
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('rental_date', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('rental_date', '<=', $request->end_date);
        }
        
        // Search by user name or equipment name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('equipment', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            });
        }
        
        // Export functionality
        if ($request->has('export')) {
            $rentals = $query->get();
            
            if ($request->export == 'pdf') {
                return $this->exportToPDF($rentals);
            } elseif ($request->export == 'excel') {
                return $this->exportToExcel($rentals);
            }
        }
        
        $rentals = $query->paginate(15);
        
        return view('admin.rentals.index', compact('rentals'));
    }
    
    public function show(Rental $rental)
    {
        $rental->load(['user', 'equipment']);
        
        // Calculate statistics for this user
        $userStats = [
            'total_rentals' => $rental->user->rentals()->count(),
            'completed_rentals' => $rental->user->rentals()->where('status', 'completed')->count(),
            'total_spent' => $rental->user->rentals()->where('status', 'completed')->sum('total_price'),
        ];
        
        return view('admin.rentals.show', compact('rental', 'userStats'));
    }
    
    public function approve(Rental $rental)
    {
        // Check if equipment has enough stock
        if ($rental->equipment->stock < 1) {
            return back()->with('error', 'Stok peralatan tidak mencukupi.');
        }
        
        $rental->update([
            'status' => 'active',
            'approved_at' => now()
        ]);
        
        // Decrease equipment stock
        $rental->equipment->decrement('stock', 1);
        
        // Send notification to user (optional)
        // Mail::to($rental->user->email)->send(new RentalApproved($rental));
        
        return back()->with('success', 'Penyewaan berhasil disetujui.');
    }
    
    public function reject(Rental $rental)
    {
        $rental->update([
            'status' => 'rejected',
            'rejected_at' => now()
        ]);
        
        // Send notification to user (optional)
        // Mail::to($rental->user->email)->send(new RentalRejected($rental));
        
        return back()->with('success', 'Penyewaan berhasil ditolak.');
    }
    
    public function complete(Rental $rental)
    {
        $rental->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
        
        // Return equipment stock
        $rental->equipment->increment('stock', 1);
        
        return back()->with('success', 'Penyewaan berhasil diselesaikan.');
    }
    
    public function destroy(Rental $rental)
    {
        // Return stock if rental was active
        if ($rental->status == 'active') {
            $rental->equipment->increment('stock', 1);
        }
        
        $rental->delete();
        
        return back()->with('success', 'Penyewaan berhasil dihapus.');
    }
    
    private function exportToPDF($rentals)
    {
        // Implement PDF export using DomPDF or similar
        // For now, return back with message
        return back()->with('info', 'Fitur export PDF akan segera tersedia.');
    }
    
    private function exportToExcel($rentals)
    {
        // Implement Excel export using Maatwebsite/Laravel-Excel
        // For now, return back with message
        return back()->with('info', 'Fitur export Excel akan segera tersedia.');
    }
}