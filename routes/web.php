<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\OrganismeController;
use App\Http\Controllers\TheseController;
use App\Http\Controllers\RoleJuryController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes auth générées par Breeze (login, register, etc.)
require __DIR__.'/auth.php';

// Toutes les routes protégées — login obligatoire
Route::middleware(['auth'])->group(function () {

    // Dashboard — utilisateur vérifié seulement
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profil — tout utilisateur connecté
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Thèses — tous les rôles
    Route::resource('theses', TheseController::class);

    // Personnels — DOYEN et GEST uniquement
    Route::resource('personnels', PersonnelController::class)
         ->middleware('check.role:DOYEN,GEST');

    // Organismes — DOYEN et GEST uniquement
    Route::resource('organismes', OrganismeController::class)
         ->middleware('check.role:DOYEN,GEST');

    // Rôles jury — DOYEN et GEST uniquement
    Route::resource('roles-jury', RoleJuryController::class)
         ->middleware('check.role:DOYEN,GEST');
});
