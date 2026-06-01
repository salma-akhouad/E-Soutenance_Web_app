<?php

use App\Http\Controllers\AnnexeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeRapporteurController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\OrganismeController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoleJuryController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\StructureRechercheController;
use App\Http\Controllers\TheseController;
use App\Models\These;
use App\Services\DSpaceService;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Page publique des soutenances — accessible sans connexion
Route::get('/soutenances', function () {
    $theses = These::with(['directeur', 'formation'])
        ->where('eta_ths', 'soutenance_planifiee')
        ->orderBy('date_sou_ths')
        ->get();

    return view('soutenances.public', compact('theses'));
})->name('soutenances.public');

// Routes auth générées par Breeze
require __DIR__.'/auth.php';

// Toutes les routes protégées — login obligatoire
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Thèses — CRUD + transitions d'états
    Route::resource('theses', TheseController::class)
        ->parameters(['theses' => 'these']);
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
    Route::resource('structures', StructureRechercheController::class)
        ->middleware('check.role:DOYEN,GEST');

    Route::resource('demandes', DemandeRapporteurController::class)
        ->middleware('check.role:DOYEN,GEST,RAPP');

    // Rôles jury — DOYEN et GEST uniquement
    Route::resource('roles-jury', RoleJuryController::class)
        ->middleware('check.role:DOYEN,GEST');

    // MODULE NOUR — DossierController
    Route::post('/theses/{these}/upload', [DossierController::class, 'upload'])
        ->name('dossier.upload');
    Route::patch('/documents/{document}/valider', [DossierController::class, 'validerDocument'])
        ->name('dossier.valider');
    Route::get('/documents/{document}/download', [DossierController::class, 'download'])
        ->name('dossier.download');

    // TEST DSPACE — à supprimer après
    Route::get('/test-dspace', function () {
        $dspace = new DSpaceService;
        $result = $dspace->deposerThese([
            'titre' => 'Test Thèse E-Soutenance FSTM',
            'auteur' => 'Doctorant Test',
            'directeur' => 'Pr. Test',
            'date' => now()->format('Y-m-d'),
            'resume' => 'Thèse de test depuis E-Soutenance',
        ]);
        dd($result);
    })->middleware('auth');

    // Statistiques — GEST uniquement
    Route::get('/statistiques', [StatistiqueController::class, 'index'])
        ->name('statistiques.index')
        ->middleware('check.role:GEST');

    // Téléchargement des modèles d'annexes
    Route::get('/annexes/annexe1', [AnnexeController::class, 'annexe1'])->name('annexe.1');
    Route::get('/annexes/annexe2', [AnnexeController::class, 'annexe2'])->name('annexe.2');
    Route::get('/annexes/annexe3', [AnnexeController::class, 'annexe3'])->name('annexe.3');
    Route::get('/annexes/annexe4', [AnnexeController::class, 'annexe4'])->name('annexe.4');
    Route::get('/annexes/annexe5', [AnnexeController::class, 'annexe5'])->name('annexe.5');
    Route::get('/annexes/annexe6', [AnnexeController::class, 'annexe6'])->name('annexe.6');


    Route::get('/theses/{these}/proposer-rapporteurs', [TheseController::class, 'proposerRapporteurs'])
    ->name('theses.proposer-rapporteurs');
    Route::post('/theses/{these}/soumettre-propositions', [TheseController::class, 'soumettrePropositions'])
    ->name('theses.soumettre-propositions'); 

    Route::get('/theses/{these}/annexe1', [AnnexeController::class, 'genererAnnexe1'])->name('these.annexe1');
    Route::get('/theses/{these}/annexe3', [AnnexeController::class, 'genererAnnexe3'])->name('these.annexe3');

});
