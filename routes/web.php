<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RiceController;
use App\Models\Rice;
use App\Models\Order;
use App\Models\Payment;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // RICE CRUD
    Route::resource('rices', RiceController::class);

    // DASHBOARD (ONLY ONCE)
    Route::get('/dashboard', function () {

        return view('dashboard', [
            'riceCount' => Rice::count(),
            'orderCount' => Order::count(),
            'totalSales' => Payment::where('status', 'Paid')->sum('amount'),
            'unpaidCount' => Payment::where('status', 'Unpaid')->count(),
        ]);

    })->name('dashboard');

});

require __DIR__.'/auth.php';