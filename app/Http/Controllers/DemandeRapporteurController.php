<?php

namespace App\Http\Controllers;

use App\Mail\DemandeRapporteurMail;
use App\Models\DemandeRapporteur;
use App\Models\Personnel;
use App\Models\These;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DemandeRapporteurController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = DemandeRapporteur::with(['these', 'rapporteur']);

        if ($user->isRapporteur()) {
            $query->where('cd_per_rapporteur', $user->cd_per);
        }
        // DOYEN + GEST see all — no filter needed

        $demandes = $query->get();

        return view('demandes.index', compact('demandes'));
    }

    public function create()
    {
        if (! auth()->user()->isDoyen()) {
            abort(403);
        }
        $theses = These::all();
        $personnels = Personnel::all();

        return view('demandes.create', compact('theses', 'personnels'));
    }

    public function store(Request $request)
    {
        if (! auth()->user()->isDoyen()) {
            abort(403);
        }
        $request->validate([
            'date_dmrap' => 'required|date',
            'date_lim_dmrap' => 'nullable|date',
            'cd_apoges' => 'required|string|max:30',
            'cd_ths' => 'required|exists:theses,cd_ths',
            'cd_per_rapporteur' => 'nullable|exists:personnels,cd_per',
            'statut' => 'required|in:envoye,recu,favorable,defavorable',
        ]);

        $count = DemandeRapporteur::where('cd_ths', $request->cd_ths)->count();
        if ($count >= 5) {
            return back()->with('error', 'Maximum 5 demandes de rapport par thèse.');
        }

        $demande = DemandeRapporteur::create($request->only([
            'date_dmrap', 'date_lim_dmrap', 'cd_apoges',
            'cd_ths', 'cd_per_rapporteur', 'statut',
        ]));

        // Envoyer email au rapporteur si désigné
        if ($request->cd_per_rapporteur) {
            $these = These::find($request->cd_ths);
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
        $demande = DemandeRapporteur::findOrFail($id);
        $theses = These::all();
        $personnels = Personnel::all();

        return view('demandes.edit', compact('demande', 'theses', 'personnels'));
    }

    public function update(Request $request, $id)
    {
        $demande = DemandeRapporteur::findOrFail($id);
        $request->validate([
            'date_lim_dmrap' => 'nullable|date',
            'cd_per_rapporteur' => 'nullable|exists:personnels,cd_per',
            'statut' => 'required|in:envoye,recu,favorable,defavorable',
        ]);
        $demande->update($request->only(['date_lim_dmrap', 'cd_per_rapporteur', 'statut']));

        // ═══ TRANSITION CRITIQUE ═══
        // Si 3 rapports favorables → passer la thèse à RAPPORTS_RECUS
        $these = $demande->these;
        if ($these) {
            $nbFavorables = $these->demandesRapporteur()
                ->where('statut', 'favorable')
                ->count();

            if ($nbFavorables >= 3 && $these->eta_ths === These::ETAT_RAPPORTEURS_DESIGNES) {
                $these->update(['eta_ths' => These::ETAT_RAPPORTS_RECUS]);
            }
        }

        return redirect()->route('demandes.index')
            ->with('success', 'Demande modifiée avec succès !');
    }

    public function destroy($id)
    {
        if (! auth()->user()->isDoyen()) {
            abort(403);
        }
        DemandeRapporteur::findOrFail($id)->delete();

        return redirect()->route('demandes.index')
            ->with('success', 'Demande supprimée !');
    }
}
