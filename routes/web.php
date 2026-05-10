<?php

use App\Http\Controllers\OrganismeController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StructureRechercheController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoleJuryController;
use App\Http\Controllers\TheseController;
use App\Http\Controllers\AnnexeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemandeRapporteurController;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes auth générées par Breeze
require __DIR__.'/auth.php';

// Toutes les routes protégées — login obligatoire
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Thèses — CRUD + transitions d'états
    Route::resource('theses', TheseController::class)
         ->parameters(['theses' => 'these']);

    Route::patch('/theses/{these}/valider', [TheseController::class, 'valider'])->name('theses.valider');
    Route::get('/theses/{these}/jury', [TheseController::class, 'proposerJury'])->name('theses.jury');
    Route::post('/theses/{these}/jury', [TheseController::class, 'confirmerJury'])->name('theses.confirmerJury');
    Route::patch('/theses/{these}/decision', [TheseController::class, 'enregistrerDecision'])->name('theses.enregistrerDecision');
    Route::patch('/theses/{these}/cloturer', [TheseController::class, 'cloturer'])->name('theses.cloturer');

    // MODULE NOUHA — Annexes PDF
    Route::get('/theses/{these}/annexe1', [AnnexeController::class, 'annexe1'])->name('annexe1');
    Route::get('/theses/{these}/annexe2', [AnnexeController::class, 'annexe2'])->name('annexe2');
    Route::get('/theses/{these}/annexe3', [AnnexeController::class, 'annexe3'])->name('annexe3');
    Route::get('/theses/{these}/annexe4', [AnnexeController::class, 'annexe4'])->name('annexe4');
    Route::get('/theses/{these}/annexe5', [AnnexeController::class, 'annexe5'])->name('annexe5');
    Route::get('/theses/{these}/annexe6', [AnnexeController::class, 'annexe6'])->name('annexe6');

    // Rôles — GEST uniquement
    Route::resource('roles', RoleController::class)
         ->middleware('check.role:GEST');

    // Personnels — DOYEN et GEST uniquement
    Route::resource('personnels', PersonnelController::class)
         ->middleware('check.role:DOYEN,GEST');

    // Organismes — DOYEN et GEST uniquement
    Route::resource('organismes', OrganismeController::class)
         ->middleware('check.role:DOYEN,GEST');

    // MODULE FATIMA — Structures + Demandes + Dashboard
    Route::resource('structures', StructureRechercheController::class);
    Route::resource('demandes', DemandeRapporteurController::class);
    Route::get('/accueil', [DashboardController::class, 'index'])->name('accueil');
    
    // Rôles jury — DOYEN et GEST uniquement
    Route::resource('roles-jury', RoleJuryController::class)
         ->middleware('check.role:DOYEN,GEST');

    // MODULE SALMA — These + Jury
    // (Salma ajoutera ses routes ici)
});

// Route temporaire pour tester tes vues
Route::get('/test-dashboard/{role}', function ($role) {
    $personnel = \App\Models\Personnel::first(); 

    // On cherche une thèse en base de données, sinon on met null
    $these = \App\Models\These::first(); 

    return view("dashboard.$role", [
        'role' => $role,
        'personnel' => $personnel,
        'these' => $these, // Ajout de la variable qui manquait
    ]);
});
