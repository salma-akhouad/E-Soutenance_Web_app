<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Personnel;
use App\Models\StructureRecherche;
use App\Models\These;
use Illuminate\Http\Request;

class TheseController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = These::with(['directeur', 'formation']);

        if ($user->isDoctorant()) {
            $query->where('cd_apoges', $user->cd_apoge);

        } elseif ($user->isDirecteur() && $user->cd_per) {
            $query->where(function ($q) use ($user) {
                $q->where('personnel_dir', $user->cd_per)
                    ->orWhere('personnel_co_dir', $user->cd_per);
            });

        } elseif ($user->isRapporteur() && $user->cd_per) {
            $query->whereHas('demandesRapporteur', function ($q) use ($user) {
                $q->where('cd_per_rapporteur', $user->cd_per);
            });

        } elseif ($user->isJury() && $user->cd_per) {
            $query->whereHas('jurys', function ($q) use ($user) {
                $q->where('cd_per', $user->cd_per);
            });
        }

        $theses = $query->paginate(15);

        return view('these.index', compact('theses'));
    }

    public function create()
    {
        $directeurs = Personnel::orderBy('lib_nom_per')->get();
        $formations = Formation::orderBy('intitule_form')->get();
        $structuresRecherche = StructureRecherche::orderBy('lib_sr')->get();

        return view('these.create', compact('directeurs', 'formations', 'structuresRecherche'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cd_ths' => ['required', 'string', 'max:20', 'unique:theses,cd_ths'],
            'sjt_ths' => ['required', 'string', 'max:500'],
            'personnel_dir' => ['required', 'exists:personnels,cd_per'],
            'cd_form' => ['required', 'exists:formations,cd_form'],
            'cd_sr' => ['nullable', 'exists:structure_recherches,cd_sr'],
        ]);

        $user = auth()->user();

        These::create([
            'cd_ths' => strtoupper($request->cd_ths),
            'sjt_ths' => $request->sjt_ths,
            'eta_ths' => These::ETAT_DEPOSE,
            'personnel_dir' => $request->personnel_dir,
            'personnel_co_dir' => $request->personnel_co_dir,
            'cd_form' => $request->cd_form,
            'cd_sr' => $request->cd_sr,
            'cd_apoges' => $user->isDoctorant() ? $user->cd_apoge : $request->cd_apoges,
        ]);

        return redirect()->route('theses.index')
            ->with('success', 'Dossier de thèse soumis avec succès.');
    }

    public function show(string $id)
    {
        $these = These::findOrFail($id);

        $these->load([
            'directeur',
            'coDirecteur',
            'formation',
            'structureRecherche',
            'jurys.personnel',
            'jurys.roleJury',
            'demandesRapporteur',
        ]);

        return view('these.show', compact('these'));
    }

    public function edit(string $id)
    {
        $these = These::findOrFail($id);
        $user = auth()->user();

        if (! $user->isDoyen() && ! $user->isChargeGestion()) {
            if ($user->isDirecteur() && $these->personnel_dir !== $user->cd_per) {
                abort(403, 'Vous ne pouvez pas modifier cette thèse.');
            }
        }

        $directeurs = Personnel::orderBy('lib_nom_per')->get();
        $formations = Formation::orderBy('intitule_form')->get();
        $structuresRecherche = StructureRecherche::orderBy('lib_sr')->get();

        return view('these.edit', compact('these', 'directeurs', 'formations', 'structuresRecherche'));
    }

    public function update(Request $request, string $id)
    {
        $these = These::findOrFail($id);
        $user = auth()->user();

        if (! $user->isDoyen() && ! $user->isChargeGestion()) {
            if ($user->isDirecteur() && $these->personnel_dir !== $user->cd_per) {
                abort(403, 'Vous ne pouvez pas modifier cette thèse.');
            }
        }

        $request->validate([
            'sjt_ths' => ['required', 'string', 'max:500'],
            'personnel_dir' => ['required', 'exists:personnels,cd_per'],
            'cd_form' => ['required', 'exists:formations,cd_form'],
            'cd_sr' => ['nullable', 'exists:structure_recherches,cd_sr'],
        ]);

        $these->update([
            'sjt_ths' => $request->sjt_ths,
            'personnel_dir' => $request->personnel_dir,
            'personnel_co_dir' => $request->personnel_co_dir,
            'cd_form' => $request->cd_form,
            'cd_sr' => $request->cd_sr,
        ]);

        return redirect()->route('theses.show', $these->cd_ths)
            ->with('success', 'Thèse modifiée avec succès.');
    }

    public function destroy(string $id)
    {
        $these = These::findOrFail($id);

        if ($these->eta_ths !== These::ETAT_DEPOSE) {
            return redirect()->route('theses.index')
                ->with('error', 'Impossible de supprimer une thèse déjà en cours de traitement.');
        }

        $these->delete();

        return redirect()->route('theses.index')
            ->with('success', 'Dossier supprimé.');
    }
}
