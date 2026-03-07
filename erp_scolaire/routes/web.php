<?php

use App\Http\Controllers\ConfigurationAppController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('eleves', EleveController::class);

    Route::get('/configuration-app', [ConfigurationAppController::class, 'index'])->name('configuration-app.index');
    Route::put('/configuration-app/{section}', [ConfigurationAppController::class, 'update'])->name('configuration-app.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
