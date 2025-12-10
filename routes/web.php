<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ProfileController;
use App\Models\Destination;
use Illuminate\Http\Request;

// ==================== PUBLIC ROUTES ====================

// 🔹 Home (Public - untuk guest dan login user)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 🔹 Search route (Public)
Route::get('/search', function (Request $request) {
    $request->validate([
        'budget' => 'required|numeric|min:0',
        'location' => 'required|string',
        'category' => 'required|string'
    ]);

    $budget = (int) $request->budget;
    $location = $request->location;
    $category = $request->category;

    $results = Destination::where('estimated_cost', '<=', $budget)
        ->where('location', 'LIKE', "%{$location}%")
        ->where('category', $category)
        ->orderBy('estimated_cost', 'asc')
        ->paginate(10)
        ->withQueryString();

    if ($results->count() == 0) {
        $suggestedBudget = (int) ceil($budget * 1.1);
        $suggestions = Destination::where('estimated_cost', '<=', $suggestedBudget)
            ->where('location', 'LIKE', "%{$location}%")
            ->where('category', $category)
            ->orderBy('estimated_cost', 'asc')
            ->limit(5)
            ->get();

        return view('search', compact('results','suggestions','suggestedBudget'));
    }

    return view('search', compact('results'));
})->name('search');

// ==================== AUTHENTICATED USER ROUTES ====================

Route::middleware(['auth', 'verified'])->group(function () {
    // 👤 User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🎯 User Dashboard
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');
});

// ==================== ADMIN ROUTES ====================

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Destination Management
    Route::resource('destinations', DestinationController::class);
});

// ==================== AUTH ROUTES ====================

require __DIR__.'/auth.php';
