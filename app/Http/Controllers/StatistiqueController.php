<?php

namespace App\Http\Controllers;

use App\Models\These;
use App\Models\Personnel;
use App\Models\Formation;
use App\Models\DemandeRapporteur;
use Carbon\Carbon;

class StatistiqueController extends Controller
{
    public function index()
    {
        // ── KPIs ──
        $total     = These::count();
        $soutenues = These::where('eta_ths', These::ETAT_SOUTENU)->count()
                   + These::where('eta_ths', These::ETAT_CLOTURE)->count();
        $cloturees = These::where('eta_ths', These::ETAT_CLOTURE)->count();
        $en_cours  = These::whereNotIn('eta_ths', [These::ETAT_SOUTENU, These::ETAT_CLOTURE])->count();
        $taux_reussite = $total > 0 ? round(($soutenues / $total) * 100) : 0;

        $stats = compact('total', 'soutenues', 'cloturees', 'en_cours', 'taux_reussite');

        // ── Par formation ──
        $parFormation = Formation::withCount('theses')
            ->get()
            ->map(fn($f) => [
                'label' => $f->intitule_form,
                'nb'    => $f->theses_count,
            ])
            ->toArray();

        // ── Directeurs les plus actifs ──
        $directeurs = Personnel::withCount(['thesesDirigees'])
            ->having('theses_dirigees_count', '>', 0)
            ->orderByDesc('theses_dirigees_count')
            ->take(5)
            ->get()
            ->map(fn($p) => [
                'label'  => $p->lib_nom_per . ' ' . $p->lib_pren_per,
                'nb'     => $p->theses_dirigees_count,
                'cd_per' => $p->cd_per,
            ])
            ->toArray();

        // ── Évolution mensuelle (6 derniers mois) ──
        $parMois = [];
        for ($i = 5; $i >= 0; $i--) {
            $mois = Carbon::now()->subMonths($i);
            $parMois[] = [
                'label'   => $mois->translatedFormat('M'),
                'depose'  => These::whereYear('created_at', $mois->year)
                                  ->whereMonth('created_at', $mois->month)
                                  ->count(),
                'valide'  => These::whereYear('updated_at', $mois->year)
                                  ->whereMonth('updated_at', $mois->month)
                                  ->where('eta_ths', These::ETAT_VALIDE)
                                  ->count(),
                'soutenu' => These::whereYear('updated_at', $mois->year)
                                  ->whereMonth('updated_at', $mois->month)
                                  ->where('eta_ths', These::ETAT_SOUTENU)
                                  ->count(),
            ];
        }

        // ── Rapporteurs les plus sollicités ──
        $personnels = Personnel::withCount(['demandesRapporteur'])
            ->having('demandes_rapporteur_count', '>', 0)
            ->orderByDesc('demandes_rapporteur_count')
            ->take(6)
            ->get()
            ->map(fn($p) => [
                'label' => $p->lib_nom_per . ' ' . $p->lib_pren_per,
                'nb'    => $p->demandes_rapporteur_count,
            ])
            ->toArray();

        return view('statistiques.index', compact(
            'stats', 'parFormation', 'directeurs', 'parMois', 'personnels'
        ));
    }
}