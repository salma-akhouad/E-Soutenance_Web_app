<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Personnel;
use App\Models\RoleJury;
use App\Models\StructureRecherche;
use App\Models\These;
use App\Models\TheseJuryPersonnel;
use App\Services\DSpaceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\PropositionRapporteur;

class TheseController extends Controller
{
    // CRUD DE BASE

    /**
     * Liste des thèses — filtrée selon le rôle de l'utilisateur connecté.
     */
    public function index()
    {
        $user = auth()->user();

        // DOCT — redirigé directement vers sa thèse
        if ($user->isDoctorant()) {
            $these = These::where('cd_apoges', $user->cd_apoge)->first();
            if ($these) {
                return redirect()->route('theses.show', $these->cd_ths);
            }

            return redirect()->route('dashboard')
                ->with('info', 'Votre dossier n\'a pas encore été créé par le service de gestion.');
        }

        // Construire la requête de base avec les relations nécessaires pour l'affichage
        $query = These::with(['directeur', 'formation']);

        if ($user->isChargeGestion()) {
    // Filtres GEST
    if (request('eta_ths')) {
        $query->where('eta_ths', request('eta_ths'));
    }
    if (request('cd_form')) {
        $query->where('cd_form', request('cd_form'));
    }
    if (request('cd_sr')) {
        $query->where('cd_sr', request('cd_sr'));
    }
    if (request('personnel_dir')) {
        $query->where('personnel_dir', request('personnel_dir'));
    }
    if (request('search')) {
        $query->where(function($q) {
            $q->where('sjt_ths', 'like', '%'.request('search').'%')
              ->orWhere('cd_ths', 'like', '%'.request('search').'%')
              ->orWhere('cd_apoges', 'like', '%'.request('search').'%');
        });
    }
} elseif ($user->isDirecteur()) {
            if ($user->cd_per) {
                $query->where(function ($q) use ($user) {
                    $q->where('personnel_dir', $user->cd_per)
                        ->orWhere('personnel_co_dir', $user->cd_per);
                });
            }

        } elseif ($user->isDoyen()) {
            // DOYEN voit uniquement les thèses validées — son rôle commence ici
            $query->where('eta_ths', These::ETAT_VALIDE);

        } elseif ($user->isRapporteur() && $user->cd_per) {
            // RAPP voit seulement les thèses où il est désigné rapporteur
            $query->whereHas('demandesRapporteur', function ($q) use ($user) {
                $q->where('cd_per_rapporteur', $user->cd_per);
            });

        } elseif ($user->isJury() && $user->cd_per) {
            // JURY voit seulement les thèses dont il est membre
            $query->whereHas('jurys', function ($q) use ($user) {
                $q->where('cd_per', $user->cd_per);
            });

        } else {
            // Rôle non reconnu — accès refusé
            abort(403);
        }

        $theses = $query->paginate(15);

// Données pour les filtres — GEST uniquement
$formations = $user->isChargeGestion() ? Formation::orderBy('intitule_form')->get() : collect();
$structures = $user->isChargeGestion() ? StructureRecherche::orderBy('libelle_sr')->get() : collect();
$directeurs = $user->isChargeGestion() ? Personnel::whereIn('cd_per', These::pluck('personnel_dir')->unique())->orderBy('lib_nom_per')->get() : collect();

return view('these.index', compact('theses', 'formations', 'structures', 'directeurs'));
    }

    /**
     * Formulaire de création — GEST uniquement.
     * Le doctorant dépose son dossier physiquement, le GEST l'encode.
     */
    public function create()
    {
        // Seul le GEST encode les dossiers dans le système
        if (! auth()->user()->isChargeGestion()) {
            abort(403, 'Seul le chargé de gestion peut créer un dossier.');
        }

        $personnels = Personnel::orderBy('lib_nom_per')->get();
        $formations = Formation::orderBy('intitule_form')->get();
        $structures = StructureRecherche::orderBy('libelle_sr')->get();

        return view('these.create', compact('personnels', 'formations', 'structures'));
    }

    /**
     * Enregistrement de la nouvelle thèse — GEST uniquement.
     * Le code cd_ths est généré automatiquement pour garantir l'unicité.
     */
    public function store(Request $request)
    {
        if (! auth()->user()->isChargeGestion()) {
            abort(403, 'Seul le chargé de gestion peut créer un dossier.');
        }

        $request->validate([
            'sjt_ths' => ['required', 'string', 'max:250'],
            'personnel_dir' => ['required', 'exists:personnels,cd_per'],
            'personnel_co_dir' => ['nullable', 'exists:personnels,cd_per'],
            'cd_form' => ['required', 'exists:formations,cd_form'],
            'cd_sr' => ['nullable', 'exists:structure_recherches,cd_sr'],
            'cd_apoges' => ['required', 'string', 'max:20'],
        ]);

        // Générer le code thèse automatiquement : THS0000001, THS0000002...
        $last = These::orderBy('cd_ths', 'desc')->first();
        $num = $last ? (intval(substr($last->cd_ths, 3)) + 1) : 1;
        $cd_ths = 'THS'.str_pad($num, 7, '0', STR_PAD_LEFT);

        These::create([
            'cd_ths' => $cd_ths,
            'sjt_ths' => $request->sjt_ths,
            'personnel_dir' => $request->personnel_dir,
            'personnel_co_dir' => $request->personnel_co_dir,
            'cd_form' => $request->cd_form,
            'cd_sr' => $request->cd_sr,
            'cd_apoges' => $request->cd_apoges,
            // État initial — le dossier vient d'être déposé
            'eta_ths' => These::ETAT_DEPOSE,
        ]);

        return redirect()->route('theses.index')
            ->with('success', 'Dossier de thèse créé avec succès.');
    }

    /**
     * Détail complet d'une thèse.
     * DOYEN est le seul rôle sans accès au show — il agit depuis l'index uniquement.
     * Chaque rôle ne peut voir que les thèses qui le concernent.
     */
    public function show(These $these)
    {
        $user = auth()->user();

        // DOYEN — pas d'accès au détail, il agit depuis l'index
        if ($user->isDoyen()) {
            abort(403);
        }

        // DOCT — peut voir uniquement sa propre thèse
        if ($user->isDoctorant() && $these->cd_apoges !== $user->cd_apoge) {
            abort(403);
        }

        // DIR — peut voir seulement ses thèses (principal ou co-directeur)
        if ($user->isDirecteur() &&
            $these->personnel_dir !== $user->cd_per &&
            $these->personnel_co_dir !== $user->cd_per) {
            abort(403);
        }

        // RAPP — peut voir seulement les thèses où il est désigné
        if ($user->isRapporteur()) {
            $estDesigne = $these->demandesRapporteur()
                ->where('cd_per_rapporteur', $user->cd_per)
                ->exists();
            if (! $estDesigne) {
                abort(403);
            }
        }

        // JURY — peut voir seulement les thèses dont il est membre
        if ($user->isJury()) {
            $estMembre = $these->jurys()
                ->where('cd_per', $user->cd_per)
                ->exists();
            if (! $estMembre) {
                abort(403);
            }
        }

        // Charger toutes les relations nécessaires pour la page détail
        $these->load([
            'directeur',
            'coDirecteur',
            'formation',
            'structureRecherche',
            'documents',
            'jurys.personnel.grade',
            'jurys.roleJury',
            'demandesRapporteur.rapporteur',
        ]);

        return view('these.show', compact('these'));
    }

    /**
     * Formulaire de modification.
     * GEST peut tout modifier. DIR peut modifier seulement le lieu de soutenance.
     */
    public function edit(These $these)
    {
        $user = auth()->user();

        // Vérifier que l'utilisateur a le droit d'accéder au formulaire
        if (! $user->isChargeGestion() && ! $user->isDirecteur()) {
            abort(403);
        }

        // DIR — seulement le directeur principal de cette thèse
        if ($user->isDirecteur() && $these->personnel_dir !== $user->cd_per) {
            abort(403);
        }

        $personnels = Personnel::orderBy('lib_nom_per')->get();
        $formations = Formation::orderBy('intitule_form')->get();
        $structures = StructureRecherche::orderBy('libelle_sr')->get();

        return view('these.edit', compact('these', 'personnels', 'formations', 'structures'));
    }

    /**
     * Enregistrement des modifications.
     * GEST peut tout modifier. DIR peut modifier seulement lib_cmt_leu_sou_ths.
     */
    public function update(Request $request, These $these)
    {
        $user = auth()->user();

        if (! $user->isChargeGestion() && ! $user->isDirecteur()) {
            abort(403);
        }

        if ($user->isChargeGestion()) {
            // GEST peut modifier tous les champs principaux
            $request->validate([
                'sjt_ths' => ['required', 'string', 'max:250'],
                'personnel_dir' => ['required', 'exists:personnels,cd_per'],
                'personnel_co_dir' => ['nullable', 'exists:personnels,cd_per'],
                'cd_form' => ['required', 'exists:formations,cd_form'],
                'cd_sr' => ['nullable', 'exists:structure_recherches,cd_sr'],
                'cd_apoges' => ['nullable', 'string', 'max:20'],
            ]);

            $these->update($request->only([
                'sjt_ths', 'personnel_dir', 'personnel_co_dir',
                'cd_form', 'cd_sr', 'cd_apoges',
            ]));

        } elseif ($user->isDirecteur()) {
            // DIR peut seulement proposer le lieu de soutenance
            if ($these->personnel_dir !== $user->cd_per) {
                abort(403);
            }

            $request->validate([
                'lib_cmt_leu_sou_ths' => ['nullable', 'string', 'max:200'],
            ]);

            $these->update($request->only(['lib_cmt_leu_sou_ths']));
        }

        return redirect()->route('theses.show', $these->cd_ths)
            ->with('success', 'Thèse mise à jour avec succès.');
    }

    /**
     * Suppression d'une thèse — GEST uniquement.
     * Impossible si la thèse a déjà commencé son traitement.
     */
    public function destroy(These $these)
    {
        if (! auth()->user()->isChargeGestion()) {
            abort(403);
        }

        // Protéger les thèses déjà en cours de traitement
        if ($these->eta_ths !== These::ETAT_DEPOSE) {
            return back()->with('error',
                'Impossible de supprimer une thèse déjà en cours de traitement.');
        }

        $these->delete();

        return redirect()->route('theses.index')
            ->with('success', 'Dossier supprimé.');
    }

    // ═══════════════════════════════════════════════════════════
    // TRANSITIONS D'ÉTATS — WORKFLOW
    // ═══════════════════════════════════════════════════════════

    /**
     * GEST valide le dossier après vérification des pièces et approbation commission.
     * ETAT_DEPOSE → ETAT_VALIDE (une seule étape — pas de VERIFIE intermédiaire)
     */
    public function valider(These $these)
    {
        if (! auth()->user()->isChargeGestion()) {
            abort(403);
        }

        // Ne peut valider que si le dossier est à l'état déposé
        if ($these->eta_ths !== These::ETAT_DEPOSE) {
            return back()->with('error', 'Ce dossier ne peut pas être validé dans son état actuel.');
        }

        $these->update(['eta_ths' => These::ETAT_VALIDE]);

        return back()->with('success', 'Dossier validé avec succès.');
    }

    /**
     * DIR affiche le formulaire pour proposer la composition du jury et la date.
     * Accessible seulement après réception des rapports favorables.
     */
    public function proposerJury(These $these)
    {
        $user = auth()->user();

        if (! $user->isDirecteur()) {
            abort(403);
        }

        // Seul le directeur principal peut proposer le jury
        if ($these->personnel_dir !== $user->cd_per) {
            abort(403);
        }

        // Le jury ne peut être proposé qu'après réception des rapports
        if ($these->eta_ths !== These::ETAT_RAPPORTS_RECUS) {
            abort(403);
        }

        $personnels = Personnel::orderBy('lib_nom_per')->get();
        $rolesJury = RoleJury::actifs()->get();

        return view('these.jury', compact('these', 'personnels', 'rolesJury'));
    }

    /**
     * DIR confirme la composition du jury et planifie la soutenance.
     * Règle : date de soutenance >= dernier rapport favorable + 20 jours.
     * ETAT_RAPPORTS_RECUS → ETAT_SOUTENANCE_PLANIFIEE
     */
    public function confirmerJury(Request $request, These $these)
    {
        $user = auth()->user();

        if (! $user->isDirecteur()) {
            abort(403);
        }
        if ($these->eta_ths !== These::ETAT_RAPPORTS_RECUS) {
            abort(403);
        }

        $request->validate([
            'membres' => ['required', 'array'],
            'membres.*.cd_per' => ['required', 'exists:personnels,cd_per'],
            'membres.*.cd_roj' => ['required', 'exists:role_jurys,cd_roj'],
            'date_sou_ths' => ['required', 'date'],
            'lib_cmt_leu_sou_ths' => ['required', 'string', 'max:200'],
        ]);

        // Vérifier la règle des 20 jours après le dernier rapport favorable
        $dernierRapport = $these->demandesRapporteur()
            ->where('statut', 'favorable')
            ->latest('updated_at')
            ->first();

        if (! $dernierRapport) {
            return back()->with('error', 'Aucun rapport favorable trouvé pour cette thèse.');
        }

        $dateMin = Carbon::parse($dernierRapport->updated_at)->addDays(20);
        if (! $dernierRapport) {
            return back()->with('error', 'Aucun rapport favorable trouvé pour cette thèse.');
        }

       if (Carbon::parse($request->date_sou_ths)->isBefore($dateMin)) {
    return back()
        ->withErrors(['date_sou_ths' => 'La date de soutenance doit être au minimum 20 jours après le dernier rapport favorable.'])
        ->withInput();
}

        // Supprimer l'ancien jury si existant et enregistrer le nouveau
        $these->jurys()->delete();

        foreach ($request->membres as $membre) {
            $personnel = Personnel::find($membre['cd_per']);
            TheseJuryPersonnel::create([
                'cd_ths' => $these->cd_ths,
                'cd_per' => $membre['cd_per'],
                'cd_roj' => $membre['cd_roj'],
                // Snapshot du grade au moment de la soutenance — immuable
                'grade_au_moment' => $personnel->grade->intitule_gd ?? null,
            ]);
        }

        $these->update([
            'eta_ths' => These::ETAT_SOUTENANCE_PLANIFIEE,
            'date_sou_ths' => $request->date_sou_ths,
            'lib_cmt_leu_sou_ths' => $request->lib_cmt_leu_sou_ths,
        ]);

        return redirect()->route('theses.show', $these->cd_ths)
            ->with('success', 'Jury constitué et soutenance planifiée.');
    } 
     public function proposerRapporteurs(These $these)
{
    $user = auth()->user();

    if (! $user->isDirecteur()) {
        abort(403);
    }
    if ($these->personnel_dir !== $user->cd_per) {
        abort(403);
    }
    if ($these->eta_ths !== These::ETAT_VALIDE) {
        abort(403);
    }

    $personnels = Personnel::orderBy('lib_nom_per')->get();
    $propositions = $these->propositionsRapporteurs()->with('personnel')->get();

    return view('these.proposer-rapporteurs', compact('these', 'personnels', 'propositions'));
}

public function soumettrePropositions(Request $request, These $these)
{
    $user = auth()->user();

    if (! $user->isDirecteur()) {
        abort(403);
    }
    if ($these->personnel_dir !== $user->cd_per) {
        abort(403);
    }
    if ($these->eta_ths !== These::ETAT_VALIDE) {
        abort(403);
    }

    $request->validate([
    'rapporteurs'   => ['required', 'array', 'min:5', 'max:5'],
    'rapporteurs.*' => ['required', 'exists:personnels,cd_per', 'distinct'],
]);

    // Récupérer les personnels sélectionnés
    $personnelsChoisis = Personnel::whereIn('cd_per', $request->rapporteurs)->get();

    // Compter internes et externes
    // tem_type_per : 1 = interne, 0 = externe
    $nbExternes = $personnelsChoisis->where('tem_type_per', 0)->count();
    $nbInternes = $personnelsChoisis->where('tem_type_per', 1)->count();

    // Règle : au moins 2 externes
    if ($nbExternes < 2) {
        return back()
            ->withInput()
            ->with('error', 'Vous devez proposer au moins 2 rapporteurs externes à la FSTM parmi vos ' . count($request->rapporteurs) . ' propositions.');
    }

    // Règle : au moins 1 interne
    if ($nbInternes < 1) {
        return back()
            ->withInput()
            ->with('error', 'Vous devez proposer au moins 1 rapporteur interne à la FSTM.');
    }

    // Supprimer les anciennes propositions et enregistrer les nouvelles
    $these->propositionsRapporteurs()->delete();

    foreach ($request->rapporteurs as $cd_per) {
        PropositionRapporteur::create([
            'cd_ths' => $these->cd_ths,
            'cd_per' => $cd_per,
        ]);
    }

    return redirect()->route('theses.show', $these->cd_ths)
        ->with('success', 'Vos ' . count($request->rapporteurs) . ' propositions ont été soumises avec succès. Le doyen va sélectionner 3 rapporteurs parmi vos propositions.');
}

    /**
     * GEST enregistre la décision après la soutenance.
     * ETAT_SOUTENANCE_PLANIFIEE → ETAT_SOUTENU
     */
    public function enregistrerDecision(Request $request, These $these)
    {
        if (! auth()->user()->isChargeGestion()) {
            abort(403);
        }
        if ($these->eta_ths !== These::ETAT_SOUTENANCE_PLANIFIEE) {
            abort(403);
        }

        $request->validate([
            'corrections_requises' => ['required', 'boolean'],
            // cd_per_suivi_corrections requis seulement si corrections = oui
            'cd_per_suivi_corrections' => [
                'nullable',
                'required_if:corrections_requises,1',
                'exists:personnels,cd_per',
            ],
        ]);

        $these->update([
            'eta_ths' => These::ETAT_SOUTENU,
            'corrections_requises' => $request->corrections_requises,
            'cd_per_suivi_corrections' => $request->cd_per_suivi_corrections,
        ]);

        return back()->with('success', 'Décision enregistrée avec succès.');
    }

    /**
     * GEST clôture le dossier après dépôt de la thèse finale.
     * Règle : clôture dans les 2 mois après la soutenance.
     * ETAT_SOUTENU → ETAT_CLOTURE
     */
    public function cloturer(These $these)
    {
        if (! auth()->user()->isChargeGestion()) {
            abort(403);
        }
        if ($these->eta_ths !== These::ETAT_SOUTENU) {
            abort(403);
        }

        $dateLimite = Carbon::parse($these->date_sou_ths)->addMonths(2);
        if (now()->isAfter($dateLimite)) {
            return back()->with('error', 'Le délai de 2 mois après soutenance est dépassé.');
        }

        // Dépôt automatique dans DSpace
        $dspace = new DSpaceService;
        $result = $dspace->deposerThese([
            'titre' => $these->sjt_ths,
            'auteur' => $these->cd_apoges ?? 'Doctorant FSTM',
            'directeur' => $these->directeur->lib_nom_per ?? '—',
            'date' => now()->format('Y-m-d'),
            'resume' => 'Thèse de doctorat soutenue à la FSTM Mohammedia',
        ]);

        if ($result['success']) {
            $these->update([
                'eta_ths' => These::ETAT_CLOTURE,
                'dspace_handle' => $result['handle'] ?? null,
            ]);

            return back()->with('success', 'Dossier clôturé et thèse déposée dans DSpace. Handle : '.($result['handle'] ?? 'N/A'));
        }

        // DSpace a échoué mais on clôture quand même
        $these->update(['eta_ths' => These::ETAT_CLOTURE]);

        return back()->with('warning', 'Dossier clôturé mais le dépôt DSpace a échoué. À réessayer manuellement.');
    }
}
