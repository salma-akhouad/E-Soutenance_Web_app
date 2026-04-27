<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\OrganismeController;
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
    Route::resource('personnels', PersonnelController::class);
    Route::resource('organismes', OrganismeController::class);

    // MODULE SALMA — These + Jury
    // (Salma ajoutera ses routes ici)

    // MODULE FATIMA — Structures + Demandes + Dashboard
    // (Fatima ajoutera ses routes ici)

});

require __DIR__.'/auth.php';