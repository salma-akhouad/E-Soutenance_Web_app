<?php

namespace App\Http\Controllers;

use App\Mail\DemandeRapporteurMail;
use App\Models\DemandeRapporteur;
use App\Models\Personnel;
use App\Models\These;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\PropositionRapporteur;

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

    // Le doyen choisit parmi les thèses qui ont des propositions en attente
    $theses = These::where('eta_ths', These::ETAT_VALIDE)
        ->whereHas('propositionsRapporteurs')
        ->with(['propositionsRapporteurs.personnel', 'directeur'])
        ->get();

    return view('demandes.create', compact('theses'));
}

public function store(Request $request)
{
    if (! auth()->user()->isDoyen()) {
        abort(403);
    }

    $request->validate([
        'cd_ths'           => ['required', 'exists:theses,cd_ths'],
        'rapporteurs'      => ['required', 'array', 'min:3', 'max:3'],
        'rapporteurs.*'    => ['required', 'exists:personnels,cd_per', 'distinct'],
        'date_lim_dmrap' => ['required', 'date', 'after:' . now()->addDays(30)->format('Y-m-d')],
    ]);

    $these = These::findOrFail($request->cd_ths);

    // Vérifier que les rapporteurs choisis font partie des propositions du DIR
    $propositions = $these->propositionsRapporteurs()->pluck('cd_per')->toArray();
    foreach ($request->rapporteurs as $cd_per) {
        if (! in_array($cd_per, $propositions)) {
            return back()
                ->withInput()
                ->with('error', 'Un des rapporteurs sélectionnés ne fait pas partie des propositions du directeur.');
        }
    }

    // Vérifier au moins 2 externes parmi les 3 choisis
    $personnelsChoisis = Personnel::whereIn('cd_per', $request->rapporteurs)->get();
    $nbExternes = $personnelsChoisis->where('tem_type_per', 0)->count();

    if ($nbExternes < 2) {
        return back()
            ->withInput()
            ->with('error', 'Vous devez désigner au moins 2 rapporteurs externes parmi les 3 sélectionnés.');
    }

    // Créer les 3 demandes officielles
    foreach ($request->rapporteurs as $cd_per) {
        $rapporteur = Personnel::find($cd_per);
        $demande = DemandeRapporteur::create([
            'cd_ths'             => $request->cd_ths,
            'cd_per_rapporteur'  => $cd_per,
            'statut'             => 'envoye',
            'date_dmrap'         => now(),
            'date_lim_dmrap'     => $request->date_lim_dmrap,
            'cd_apoges'          => $these->cd_apoges,
        ]);

        // Envoyer email au rapporteur
        if ($rapporteur && $rapporteur->mail_per) {
            Mail::to($rapporteur->mail_per)
                ->send(new DemandeRapporteurMail($these, $rapporteur));
        }
    }

    // Passer la thèse à ETAT_RAPPORTEURS_DESIGNES
    $these->update(['eta_ths' => These::ETAT_RAPPORTEURS_DESIGNES]);

    return redirect()->route('demandes.index')
        ->with('success', '3 rapporteurs désignés officiellement. Les emails de notification ont été envoyés.');
}

    public function edit($id)
{
    $demande = DemandeRapporteur::with(['these.directeur'])->findOrFail($id);
    
    // RAPP voit une vue dédiée simplifiée
    if (auth()->user()->isRapporteur()) {
        return view('demandes.soumettre', compact('demande'));
    }

    $theses = These::all();
    $personnels = Personnel::all();

    return view('demandes.edit', compact('demande', 'theses', 'personnels'));
}

    public function update(Request $request, $id)
{
    $demande = DemandeRapporteur::findOrFail($id);

    // Vue RAPP — soumission simplifiée
    if (auth()->user()->isRapporteur()) {
        $request->validate([
            'statut'          => ['required', 'in:favorable,defavorable'],
            'commentaire'     => ['nullable', 'string', 'max:2000'],
            'fichier_rapport' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $data = [
            'statut'      => $request->statut,
            'commentaire' => $request->commentaire,
        ];

        // Upload du rapport si fourni
        if ($request->hasFile('fichier_rapport')) {
            $path = $request->file('fichier_rapport')->store(
                'rapports/' . $demande->cd_ths, 'private'
            );
            $data['fichier_rapport'] = $path;
        }

        $demande->update($data);

        // Vérifier si 3 rapports favorables → transition automatique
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
            ->with('success', 'Votre rapport a été soumis avec succès.');
    }

    // Vue GEST/DOYEN — modification complète
    $request->validate([
        'date_lim_dmrap'    => 'nullable|date',
        'cd_per_rapporteur' => 'nullable|exists:personnels,cd_per',
        'statut'            => 'required|in:envoye,recu,favorable,defavorable',
    ]);

    $demande->update($request->only(['date_lim_dmrap', 'cd_per_rapporteur', 'statut']));

    // Vérifier si 3 rapports favorables → transition automatique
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
