<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Breeze rute
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {

    // UC3 RUTE
    Route::post('tickets/{ticket}/potvrdi', [TicketController::class, 'potvrdi'])->name('tickets.potvrdi');
    Route::post('tickets/{ticket}/vrati', [TicketController::class, 'vrati'])->name('tickets.vrati');

    // UC2 RUTE
    Route::post('tickets/{ticket}/dodela', [TicketController::class, 'dodeli'])->name('tickets.dodeli');
    Route::post('tickets/{ticket}/zapocni', [TicketController::class, 'zapocni'])->name('tickets.zapocni');
    Route::post('tickets/{ticket}/resi', [TicketController::class, 'resi'])->name('tickets.resi');

    Route::resource('categories', CategoryController::class);
    Route::resource('tickets', TicketController::class);
    Route::resource('comments', CommentController::class);

    Route::resource('users', UserController::class)->except('show');
});
