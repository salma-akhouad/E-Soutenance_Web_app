<?php

namespace App\Http\Controllers;

use App\Models\These;
use App\Models\Personnel;
use App\Models\Formation;
use App\Models\DemandeRapporteur;

class StatistiqueController extends Controller
{
    public function index()
    {
        // TODO: remplacer par vraies requêtes quand BD remplie

        $stats = [
            'total'        => 24,
            'soutenues'    => 5,
            'en_cours'     => 12,
            'cloturees'    => 4,
            'taux_reussite'=> 83,
        ];

        $parFormation = [
            ['label' => 'Doctorat en Informatique',   'nb' => 9],
            ['label' => 'Doctorat en Mathématiques',  'nb' => 7],
            ['label' => 'Doctorat en Physique',       'nb' => 5],
            ['label' => 'Doctorat en Chimie',         'nb' => 3],
        ];

        $directeurs = [
            ['label' => 'Benali Omar',    'nb' => 7],
            ['label' => 'Kettani Sara',   'nb' => 5],
            ['label' => 'Akhouad Salma',  'nb' => 4],
            ['label' => 'Idrissi Youssef','nb' => 3],
            ['label' => 'Alami Hassan',   'nb' => 2],
        ];

        $parMois = [
            ['label' => 'Jan', 'depose' => 3, 'valide' => 2, 'soutenu' => 1],
            ['label' => 'Fév', 'depose' => 5, 'valide' => 3, 'soutenu' => 0],
            ['label' => 'Mar', 'depose' => 4, 'valide' => 4, 'soutenu' => 2],
            ['label' => 'Avr', 'depose' => 6, 'valide' => 5, 'soutenu' => 1],
            ['label' => 'Mai', 'depose' => 5, 'valide' => 7, 'soutenu' => 3],
            ['label' => 'Juin','depose' => 6, 'valide' => 9, 'soutenu' => 2],
        ];

        $personnels = [
            ['label' => 'Benali Omar',    'nb' => 3],
            ['label' => 'Kettani Sara',   'nb' => 2],
            ['label' => 'Idrissi Youssef','nb' => 2],
        ];

        return view('statistiques.index', compact(
            'stats', 'parFormation', 'directeurs', 'parMois', 'personnels'
        ));
    }
}