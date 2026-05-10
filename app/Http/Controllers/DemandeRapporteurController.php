<?php

namespace App\Http\Controllers;

use App\Mail\DemandeRapporteurMail;
use App\Models\DemandeRapporteur;
use App\Models\These;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DemandeRapporteurController extends Controller
{
    public function index()
    {
        $demandes = DemandeRapporteur::with(['these', 'rapporteur'])->get();
        return view('demandes.index', compact('demandes'));
    }

    public function create()
    {
        $theses     = These::all();
        $personnels = Personnel::all();
        return view('demandes.create', compact('theses', 'personnels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_dmrap'        => 'required|date',
            'date_lim_dmrap'    => 'nullable|date',
            'cd_apoges'         => 'required|string|max:30',
            'cd_ths'            => 'required|exists:theses,cd_ths',
            'cd_per_rapporteur' => 'nullable|exists:personnels,cd_per',
            'statut'            => 'required|in:envoye,recu,favorable,defavorable',
        ]);

        $demande = DemandeRapporteur::create($request->all());

        // Envoyer email au rapporteur si désigné
        if ($request->cd_per_rapporteur) {
            $these      = These::find($request->cd_ths);
            $rapporteur = Personnel::find($request->cd_per_rapporteur);

            if ($these && $rapporteur && $rapporteur->mail_per) {
                Mail::to($rapporteur->mail_per)
                    ->send(new DemandeRapporteurMail($these, $rapporteur));
            }
        }

        return redirect()->route('demandes.index')
                         ->with('success', 'Demande créée et email envoyé avec succès !');
    }

    public function edit($id)
    {
        $demande    = DemandeRapporteur::findOrFail($id);
        $theses     = These::all();
        $personnels = Personnel::all();
        return view('demandes.edit', compact('demande', 'theses', 'personnels'));
    }

    public function update(Request $request, $id)
    {
        $demande = DemandeRapporteur::findOrFail($id);
        $request->validate([
            'date_lim_dmrap'    => 'nullable|date',
            'cd_per_rapporteur' => 'nullable|exists:personnels,cd_per',
            'statut'            => 'required|in:envoye,recu,favorable,defavorable',
        ]);
        $demande->update($request->all());
        return redirect()->route('demandes.index')
                         ->with('success', 'Demande modifiée avec succès !');
    }

    public function destroy($id)
    {
        DemandeRapporteur::findOrFail($id)->delete();
        return redirect()->route('demandes.index')
                         ->with('success', 'Demande supprimée !');
    }
}