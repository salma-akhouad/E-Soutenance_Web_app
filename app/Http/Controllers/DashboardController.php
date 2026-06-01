<?php

namespace App\Http\Controllers;

use App\Models\These;
use App\Models\Personnel;
use App\Models\DemandeRapporteur;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isChargeGestion()) {
            return $this->dashboardGest();
        } elseif ($user->isDoctorant()) {
            return $this->dashboardDoct($user);
        } elseif ($user->isDirecteur()) {
            return $this->dashboardDir($user);
        } elseif ($user->isDoyen()) {
            return $this->dashboardDoyen();
        } elseif ($user->isRapporteur()) {
            return $this->dashboardRapp($user);
        } elseif ($user->isJury()) {
            return $this->dashboardJury($user);
        }

        return view('dashboard.default');
    }

    // ── GEST ──────────────────────────────────────────────────
    // TODO: remplacer les fakes par de vraies requêtes quand la BD est remplie
    private function dashboardGest()
    {
        $stats = [
            'total'                => 24,
            'depose'               => 6,
            'valide'               => 9,
            'rapporteurs_designes' => 2,
            'rapports_recus'       => 1,
            'soutenu'              => 5,
            'cloture'              => 4,
            'utilisateurs'         => 18,
            'personnels'           => 7,
        ];

        $bloques = collect([
            (object)['sjt_ths' => 'Intelligence artificielle appliquée', 'cd_ths' => 'THS0000002', 'eta_ths' => 'depose'],
            (object)['sjt_ths' => 'Analyse des réseaux complexes', 'cd_ths' => 'THS0000003', 'eta_ths' => 'depose'],
            (object)['sjt_ths' => 'Optimisation des systèmes embarqués', 'cd_ths' => 'THS0000004', 'eta_ths' => 'valide'],
        ]);

        $recentes = collect([
            (object)['cd_ths' => 'THS0000001', 'sjt_ths' => 'Innovation de la société', 'eta_ths' => 'valide', 'directeur' => (object)['lib_nom_per' => 'Akhouad Salma']],
            (object)['cd_ths' => 'THS0000006', 'sjt_ths' => 'Gestion des risques IT', 'eta_ths' => 'valide', 'directeur' => (object)['lib_nom_per' => 'Benali Omar']],
            (object)['cd_ths' => 'THS0000008', 'sjt_ths' => 'Nouvelle thèse', 'eta_ths' => 'depose', 'directeur' => (object)['lib_nom_per' => 'Kettani Sara']],
        ]);

        return view('dashboard.gest', compact('stats', 'bloques', 'recentes'));
    }

    // ── DOCT ──────────────────────────────────────────────────
   private function dashboardDoct($user)
{
    $these = These::where('cd_apoges', $user->cd_apoge)
        ->with(['directeur', 'documents', 'formation', 'structureRecherche', 'coDirecteur'])
        ->first();

    return view('dashboard.doct', compact('these'));
}

    // ── DIR ───────────────────────────────────────────────────
   private function dashboardDir($user)
{
    $theses = These::where(function($q) use ($user) {
            $q->where('personnel_dir', $user->cd_per)
              ->orWhere('personnel_co_dir', $user->cd_per);
        })
        ->with(['formation'])
        ->orderBy('updated_at', 'desc')
        ->get();

    return view('dashboard.dir', compact('theses'));
}

    // ── DOYEN ─────────────────────────────────────────────────
   private function dashboardDoyen()
{
    $theses = These::where('eta_ths', These::ETAT_VALIDE)
    ->whereHas('propositionsRapporteurs')
    ->with(['directeur', 'formation'])
    ->get();

    $stats = [
        'total'   => 24,
        'attente' => 3,
        'ce_mois' => 2,
        'annee'   => 8,
        'depose'  => 6,
        'valide'  => 9,
        'soutenu' => 5,
        'cloture' => 4,
    ];

    $directeurs = collect([
        (object)['nb' => 7, 'directeur' => (object)['lib_nom_per' => 'Benali Omar']],
        (object)['nb' => 5, 'directeur' => (object)['lib_nom_per' => 'Kettani Sara']],
        (object)['nb' => 4, 'directeur' => (object)['lib_nom_per' => 'Akhouad Salma']],
        (object)['nb' => 3, 'directeur' => (object)['lib_nom_per' => 'Idrissi Youssef']],
        (object)['nb' => 2, 'directeur' => (object)['lib_nom_per' => 'Alami Hassan']],
    ]);

    return view('dashboard.doyen', compact('theses', 'stats', 'directeurs'));
}

    // ── RAPP ──────────────────────────────────────────────────
   private function dashboardRapp($user)
{
    $demandes = DemandeRapporteur::where('cd_per_rapporteur', $user->cd_per)
        ->with(['these'])
        ->orderBy('updated_at', 'desc')
        ->get();

    $historique = [
        'total'        => $demandes->count(),
        'favorables'   => $demandes->where('statut', 'favorable')->count(),
        'defavorables' => $demandes->where('statut', 'defavorable')->count(),
        'specialites'  => [],
    ];

    return view('dashboard.rapp', compact('demandes', 'historique'));
}

    // ── JURY ──────────────────────────────────────────────────
  private function dashboardJury($user)
{
    $theses = collect([
        (object)[
            'cd_ths'              => 'THS0000004',
            'sjt_ths'             => 'Optimisation des systèmes embarqués temps réel',
            'date_sou_ths'        => now()->addDays(12)->format('Y-m-d'),
            'lib_cmt_leu_sou_ths' => 'Salle A101 — Bâtiment principal',
            'directeur'           => (object)['lib_nom_per' => 'Benali Omar'],
            'formation'           => (object)['intitule_form' => 'Doctorat en Informatique'],
            'mon_role'            => 'Président du jury',
            'jurys'               => collect([]),
        ],
        (object)[
            'cd_ths'              => 'THS0000007',
            'sjt_ths'             => 'Analyse des réseaux complexes distribués',
            'date_sou_ths'        => now()->addDays(34)->format('Y-m-d'),
            'lib_cmt_leu_sou_ths' => 'Amphithéâtre B — FSTM',
            'directeur'           => (object)['lib_nom_per' => 'Kettani Sara'],
            'formation'           => (object)['intitule_form' => 'Doctorat en Mathématiques'],
            'mon_role'            => 'Examinateur',
            'jurys'               => collect([]),
        ],
    ]);

    $passees = 8;

    return view('dashboard.jury', compact('theses', 'passees'));
}
}