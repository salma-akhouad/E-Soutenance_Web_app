<?php

namespace App\Http\Controllers;

use App\Models\These;
use Barryvdh\DomPDF\Facade\Pdf;

class AnnexeController extends Controller
{
    // Téléchargement des annexes vierges
    public function annexe1() {
        return response()->download(public_path('annexes/annexe1.pdf'), 'Annexe1-Autorisation-Soutenance.pdf');
    }
    public function annexe2() {
        return response()->download(public_path('annexes/annexe2.pdf'), 'Annexe2-Proposition-Rapporteurs.pdf');
    }
    public function annexe3() {
        return response()->download(public_path('annexes/annexe3.pdf'), 'Annexe3-Membres-Jury.pdf');
    }
    public function annexe4() {
        return response()->download(public_path('annexes/annexe4.pdf'), 'Annexe4-PV-Soutenance.pdf');
    }
    public function annexe5() {
        return response()->download(public_path('annexes/annexe5.pdf'), 'Annexe5-Avis-Jury.pdf');
    }
    public function annexe6() {
        return response()->download(public_path('annexes/annexe6.pdf'), 'Annexe6-Attestation-Corrections.pdf');
    }

    // Génération des annexes pré-remplies
    public function genererAnnexe1(These $these)
    {
        $these->load(['directeur', 'formation', 'structureRecherche']);
        $doctorant = \App\Models\User::where('cd_apoge', $these->cd_apoges)->first();

        $pdf = Pdf::loadView('annexes.annexe1', compact('these', 'doctorant'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download("Annexe1-{$these->cd_ths}.pdf");
    }

    public function genererAnnexe3(These $these)
{
    $these->load(['directeur', 'formation', 'structureRecherche', 'jurys.personnel', 'jurys.roleJury']);
    $doctorant = \App\Models\User::where('cd_apoge', $these->cd_apoges)->first();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('annexes.annexe3', compact('these', 'doctorant'));
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download("Annexe3-{$these->cd_ths}.pdf");
}
}