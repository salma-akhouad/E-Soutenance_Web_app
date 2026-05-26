<?php

namespace App\Http\Controllers;

class AnnexeController extends Controller
{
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
}