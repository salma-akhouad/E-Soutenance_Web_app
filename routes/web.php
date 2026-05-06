<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\OrganismeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AnnexeController;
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
    Route::resource('personnels', PersonnelController::class);
    Route::resource('organismes', OrganismeController::class);

    // MODULE NOUHA — Annexes PDF
    Route::get('/theses/{these}/annexe1', [AnnexeController::class, 'annexe1'])->name('annexe1');
    Route::get('/theses/{these}/annexe2', [AnnexeController::class, 'annexe2'])->name('annexe2');
    Route::get('/theses/{these}/annexe3', [AnnexeController::class, 'annexe3'])->name('annexe3');
    Route::get('/theses/{these}/annexe4', [AnnexeController::class, 'annexe4'])->name('annexe4');
    Route::get('/theses/{these}/annexe5', [AnnexeController::class, 'annexe5'])->name('annexe5');
    Route::get('/theses/{these}/annexe6', [AnnexeController::class, 'annexe6'])->name('annexe6');

    // MODULE SALMA — These + Jury
    // (Salma ajoutera ses routes ici)

    // MODULE FATIMA — Structures + Demandes + Dashboard
    // (Fatima ajoutera ses routes ici)

});

require __DIR__.'/auth.php';