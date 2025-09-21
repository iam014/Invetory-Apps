<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // items
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items-created', [ItemController::class, 'add'])->name('items.create');
    Route::post('/items-created', [ItemController::class, 'addProcess'])->name('items.post');
    Route::get('/items-edit/{id}', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items-update/{id}', [ItemController::class, 'update'])->name('items.update');
    Route::get('/items-delete/{id}', [ItemController::class, 'delete'])->name('items.delete');
    Route::get('/items-stock-card/{id}', [ItemController::class, 'stockCard'])->name('items.stockCard');
    Route::get('/items-edit-stock/{id}', [ItemController::class, 'editStock'])->name('items.editStock');
    Route::put('/items-update-stock/{id}', [ItemController::class, 'updateStock'])->name('items.updateStock');
    
    // notification
    // Route::post('/notifications/read-all', function () {
    // auth()->user()->unreadNotifications->markAsRead();
    // return back();
    // });

});

require __DIR__.'/auth.php';