<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/players',[PlayerController::class,'index'])->name('players.index');
Route::middleware('auth')->group(function () {   Route::get('/players/create',[PlayerController::class,'create'])->name('players.create');
    Route::post('/players/store',[PlayerController::class,'store'])->name('players.store');
    Route::get('/players/{player}', [PlayerController::class, 'show'])->name('players.show');
    Route::get('/players/{player}/edit',[PlayerController::class,'edit'])->name('players.edit');
    Route::put('/players/{player}',[PlayerController::class,'update'])->name('players.update');
    Route::delete('/players/{player}',[PlayerController::class,'destroy'])->name('players.destroy');
});
});



require __DIR__.'/auth.php';
