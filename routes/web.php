<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Pagina principală: utilizatorul autentificat merge la sarcini,
// cel neautentificat vede formularul de autentificare
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('tasks.index')
        : redirect()->route('login');
});

// Rute protejate - accesibile doar utilizatorilor autentificați
Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Rută specială pentru toggle status
    Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggleStatus'])
        ->name('tasks.toggle');

    // Profil (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutele Breeze: register, login, logout, reset parolă etc.
require __DIR__.'/auth.php';
