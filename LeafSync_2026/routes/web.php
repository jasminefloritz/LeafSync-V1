<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlantController; 
use App\Http\Controllers\SalesController; // You will need this for the sales module
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('login');
});

// Logic to send users to the correct dashboard based on role
Route::get('/dashboard', function () {
    $plants = App\Models\Plant::all();
    $lowStock = App\Models\Plant::where('stock', '<=', 5)->get();

    if (Auth::user()->role === 'admin') {
        return view('dashboard', compact('plants', 'lowStock'));
    }
    
    // Directs to your new staff folder
    return view('staff.dashboard', compact('plants', 'lowStock'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Shared Routes (Both Admin and Staff)
    Route::get('/inventory', function() {
        $plants = App\Models\Plant::all();
        if (Auth::user()->role === 'admin') {
            return view('inventory', compact('plants'));
        }
        return view('staff.inventory', compact('plants'));
    })->name('inventory');

    Route::get('/add-plant', [PlantController::class, 'create'])->name('plants.create');
    Route::post('/add-plant', [PlantController::class, 'store'])->name('plants.store');
    
    // Plant Editing (Staff gets the staff version, Admin gets the admin version)
    Route::get('/edit-plant/{id}', function($id) {
        $plant = App\Models\Plant::findOrFail($id);
        if (Auth::user()->role === 'admin') {
            return view('edit-plant', compact('plant'));
        }
        return view('staff.edit-plant', compact('plant'));
    })->name('plants.edit');

    Route::put('/update-plant/{id}', [PlantController::class, 'update'])->name('plants.update');

    // Sales Module - Automatic Stock Deduction
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');

    // Admin Only Routes
    Route::middleware('can:admin-only')->group(function () {
        Route::delete('/delete-plant/{id}', [PlantController::class, 'destroy'])->name('plants.destroy');
    });

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';