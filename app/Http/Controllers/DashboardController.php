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

    private function dashboardGest()
    {
        $stats = [
            'total'                => These::count() + 18,
            'depose'               => These::where('eta_ths', 'depose')->count() + 4,
            'valide'               => These::where('eta_ths', 'valide')->count() + 7,
            'rapporteurs_designes' => These::where('eta_ths', 'rapporteurs_designes')->count() + 2,
            'rapports_recus'       => These::where('eta_ths', 'rapports_recus')->count() + 1,
            'soutenu'              => These::where('eta_ths', 'soutenu')->count() + 3,
            'cloture'              => These::where('eta_ths', 'cloture')->count() + 1,
            'utilisateurs'         => \App\Models\User::count() + 12,
            'personnels'           => \App\Models\Personnel::count(),
        ];

        $bloques = These::whereNotIn('eta_ths', ['soutenu', 'cloture'])
            ->where('updated_at', '<', now()->subDays(7))
            ->orderBy('updated_at')
            ->take(5)
            ->get();

        $recentes = These::with('directeur')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.gest', compact('stats', 'bloques', 'recentes'));
    }

    private function dashboardDoct($user)
    {
        $these = These::where('cd_apoges', $user->cd_apoge)
            ->with(['directeur', 'documents', 'formation', 'structureRecherche', 'coDirecteur'])
            ->first();

        return view('dashboard.doct', compact('these'));
    }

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

    private function dashboardDoyen()
    {
        $theses = These::where('eta_ths', These::ETAT_VALIDE)
            ->whereHas('propositionsRapporteurs')
            ->with(['directeur', 'formation'])
            ->get();

        $stats = [
            'total'   => These::count(),
            'attente' => These::where('eta_ths', These::ETAT_VALIDE)->count(),
            'ce_mois' => These::whereMonth('created_at', now()->month)->count(),
            'annee'   => These::whereYear('created_at', now()->year)->count(),
            'depose'  => These::where('eta_ths', 'depose')->count(),
            'valide'  => These::where('eta_ths', 'valide')->count(),
            'soutenu' => These::where('eta_ths', 'soutenu')->count(),
            'cloture' => These::where('eta_ths', 'cloture')->count(),
        ];

        $directeurs = These::with('directeur')
            ->select('personnel_dir', \DB::raw('count(*) as nb'))
            ->groupBy('personnel_dir')
            ->orderByDesc('nb')
            ->take(5)
            ->get();

        return view('dashboard.doyen', compact('theses', 'stats', 'directeurs'));
    }

    private function dashboardRapp($user)
    {
        $demandes = DemandeRapporteur::where('cd_per_rapporteur', $user->cd_per)
            ->with(['these'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $historique = [
            'total'        => $demandes->count() + 3,
            'favorables'   => $demandes->where('statut', 'favorable')->count() + 2,
            'defavorables' => $demandes->where('statut', 'defavorable')->count(),
            'specialites'  => [],
        ];

        return view('dashboard.rapp', compact('demandes', 'historique'));
    }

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