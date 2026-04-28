<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\OrganismeController;
use App\Http\Controllers\TheseController;
use App\Http\Controllers\RoleJuryController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Toutes les routes protégées — login obligatoire
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profil — tout utilisateur connecté
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // MODULE NOUR — Roles
    Route::resource('roles', RoleController::class)
         ->middleware('check.role:GEST');

    // MODULE NOUHA — Personnel + Organisme
    Route::resource('personnels', PersonnelController::class)
         ->middleware('check.role:DOYEN,GEST');
    Route::resource('organismes', OrganismeController::class)
         ->middleware('check.role:DOYEN,GEST');

    // MODULE SALMA — These + Jury
    Route::resource('theses', TheseController::class);
    Route::resource('roles-jury', RoleJuryController::class)
         ->middleware('check.role:DOYEN,GEST');

    // MODULE FATIMA — Structures + Demandes + Dashboard
    // (Fatima ajoutera ses routes ici)

});

require __DIR__.'/auth.php';