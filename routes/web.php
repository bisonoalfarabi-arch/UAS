<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\RentalAdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use App\Models\Rental;
use App\Models\Equipment;
use App\Http\Controllers\UserRentalController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{id}', [CatalogController::class, 'show'])->name('catalog.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ==================== USER PROTECTED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Rental routes
    Route::get('/my-rentals', [RentalController::class, 'myRentals'])->name('rentals.my');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
    Route::get('/rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');
});

// ==================== ADMIN PROTECTED ROUTES ====================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Equipment management
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
    Route::get('/equipment/create', [EquipmentController::class, 'create'])->name('equipment.create');
    Route::post('/equipment', [EquipmentController::class, 'store'])->name('equipment.store');
    Route::get('/equipment/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipment.edit');
    Route::put('/equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update');
    Route::delete('/equipment/{equipment}', [EquipmentController::class, 'destroy'])->name('equipment.destroy');
    
    // Rental management
    Route::get('/rentals', [RentalAdminController::class, 'index'])->name('rentals.index');
    Route::get('/rentals/{rental}', [RentalAdminController::class, 'show'])->name('rentals.show');
    Route::put('/rentals/{rental}/approve', [RentalAdminController::class, 'approve'])->name('rentals.approve');
    Route::put('/rentals/{rental}/reject', [RentalAdminController::class, 'reject'])->name('rentals.reject');
    Route::put('/rentals/{rental}/complete', [RentalAdminController::class, 'complete'])->name('rentals.complete');
    Route::delete('/rentals/{rental}', [RentalAdminController::class, 'destroy'])->name('rentals.destroy');
    
    // User management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    
    // Reports
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/rentals', [DashboardController::class, 'rentalReport'])->name('reports.rentals');
    Route::get('/reports/revenue', [DashboardController::class, 'revenueReport'])->name('reports.revenue');
});

// ==================== FALLBACK ROUTE ====================
Route::fallback(function () {
    return view('errors.404');
});

// ==================== TEST ROUTES (Untuk development saja) ====================
if (app()->environment('local')) {
    Route::get('/test/admin', function () {
        // Test admin middleware
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->role === 'admin') {
            return "Anda adalah admin!";
        }
        return "Anda bukan admin!";
    })->middleware('auth');
    
    Route::get('/test/seed', function () {
        // Test database seeding
        \App\Models\User::factory(5)->create();
        return "5 user berhasil dibuat!";
    });
}

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// routes/web.php

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        
        $stats = [
            'totalRentals' => Rental::where('user_id', $user->id)->count(),
            'activeRentals' => Rental::where('user_id', $user->id)
                ->where('status', 'active')->count(),
            'pendingRentals' => Rental::where('user_id', $user->id)
                ->where('status', 'pending')->count(),
            'completedRentals' => Rental::where('user_id', $user->id)
                ->where('status', 'completed')->count(),
            'totalSpent' => Rental::where('user_id', $user->id)
                ->where('status', 'completed')->sum('total_price'),
        ];
        
        return view('dashboard', compact('stats'));
    })->name('dashboard');
    
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        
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
                ->where('status', 'completed')->sum('total_price'),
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
    })->name('dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');
// routes/web.php

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Rentals
    Route::get('/my-rentals', [UserRentalController::class, 'myRentals'])->name('rentals.my');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');
    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
});