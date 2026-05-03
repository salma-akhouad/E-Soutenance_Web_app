<?php

use App\Http\Controllers\OrganismeController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleJuryController;
use App\Http\Controllers\TheseController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes auth générées par Breeze
require __DIR__.'/auth.php';

// Toutes les routes protégées — login obligatoire
Route::middleware(['auth'])->group(function () {

    // Dashboard — pas de verified middleware car utilisateurs n'a pas email_verified_at
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // THÈSES — resource + transitions d'états
    // Les permissions fines sont gérées dans le controller

    // CRUD standard — un seul resource pour éviter les conflits
    Route::resource('theses', TheseController::class)
     ->parameters(['theses' => 'these']);

    // Transitions d'états — routes supplémentaires hors CRUD
    Route::patch('/theses/{these}/valider',
        [TheseController::class, 'valider'])->name('theses.valider');

    Route::get('/theses/{these}/jury',
        [TheseController::class, 'proposerJury'])->name('theses.jury');

    Route::post('/theses/{these}/jury',
        [TheseController::class, 'confirmerJury'])->name('theses.confirmerJury');

    Route::patch('/theses/{these}/decision',
        [TheseController::class, 'enregistrerDecision'])->name('theses.enregistrerDecision');

    Route::patch('/theses/{these}/cloturer',
        [TheseController::class, 'cloturer'])->name('theses.cloturer');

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
