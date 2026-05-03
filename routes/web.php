<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StructureRechercheController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // MODULE NOUR — Roles
    Route::resource('roles', RoleController::class)
         ->middleware('check.role:GEST');

    // MODULE NOUHA — Personnel + Organisme
    // (Nouha ajoutera ses routes ici)

    // MODULE SALMA — These + Jury
    // (Salma ajoutera ses routes ici)

// MODULE FATIMA — Structures + Demandes + Dashboard
    Route::resource('structures', StructureRechercheController::class);
    Route::get('/accueil', [DashboardController::class, 'index'])->name('accueil');

});

require __DIR__.'/auth.php';