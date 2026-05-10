<?php

namespace App\Http\Controllers;

use App\Models\StructureRecherche;
use App\Models\These;
use App\Models\Personnel;
use App\Models\DemandeRapporteur;
use App\Models\User;
use App\Models\Formation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'structures'   => StructureRecherche::count(),
            'theses'       => These::count(),
            'personnels'   => Personnel::count(),
            'demandes'     => DemandeRapporteur::count(),
            'utilisateurs' => User::count(),
            'formations'   => Formation::count(),
        ];

        return view('dashboard', compact('stats'));
    }
}