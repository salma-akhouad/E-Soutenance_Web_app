<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Organisme;
use App\Models\Pays;
use App\Models\Personnel;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    public function index()
    {
        $personnels = Personnel::with(['organisme', 'grade'])->paginate(15);

        return view('personnel.index', compact('personnels'));
    }

    public function create()
    {
        $organismes = Organisme::all();
        $grades = Grade::all();
        $pays = Pays::all();

        return view('personnel.create', compact('organismes', 'grades', 'pays'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'civilite_per' => 'required|string|max:10',
            'lib_nom_per' => 'required|string|max:100',
            'lib_pren_per' => 'required|string|max:100',
            'date_nais_per' => 'required|date',
            'tel_per' => 'required|string|max:20',
            'type_per' => 'required|in:Interne,Externe',
            'mail_per' => 'required|email|unique:personnels,mail_per',
            'mail_inst' => 'nullable|email',
            'cd_org' => 'required|exists:organismes,cd_org',
            'cd_gd' => 'nullable|exists:grades,cd_gd',
            'cd_py' => 'nullable|exists:pays,cd_py',
        ]);

        // Générer cd_per automatiquement : PER001, PER002...
        $last = Personnel::orderBy('cd_per', 'desc')->first();
        $num = $last ? (intval(substr($last->cd_per, 3)) + 1) : 1;
        $validated['cd_per'] = 'PER'.str_pad($num, 3, '0', STR_PAD_LEFT);
        $validated['cd_per'] = 'PER'.str_pad($count, 3, '0', STR_PAD_LEFT);

        $validated['valide_per'] = false;
        Personnel::create($validated);

        return redirect()->route('personnels.index')
            ->with('success', 'Personnel créé avec succès!');
    }

    public function show($id)
    {
        $personnel = Personnel::with(['organisme', 'grade', 'pays'])->findOrFail($id);

        return view('personnel.show', compact('personnel'));
    }

    public function edit($id)
    {
        $personnel = Personnel::findOrFail($id);
        $organismes = Organisme::all();
        $grades = Grade::all();
        $pays = Pays::all();

        return view('personnel.edit', compact('personnel', 'organismes', 'grades', 'pays'));
    }

    public function update(Request $request, $id)
    {
        $personnel = Personnel::findOrFail($id);

        $validated = $request->validate([
            'civilite_per' => 'required|string|max:50',
            'lib_nom_per' => 'required|string|max:100',
            'lib_pren_per' => 'required|string|max:100',
            'date_nais_per' => 'required|date',
            'mail_per' => 'required|email|unique:personnels,mail_per,'.$id.',cd_per',
            'mail_inst' => 'nullable|email',
            'tel_per' => 'required|string|max:20',
            'type_per' => 'required|in:Interne,Externe',
            'cd_org' => 'required|exists:organismes,cd_org',
            'cd_gd' => 'nullable|exists:grades,cd_gd',
            'cd_py' => 'nullable|exists:pays,cd_py',
        ]);

        $personnel->update($validated);

        return redirect()->route('personnels.show', $personnel->cd_per)
            ->with('success', 'Personnel mis à jour!');
    }

    public function destroy($id)
    {
        $personnel = Personnel::findOrFail($id);

        // Check if directing any thesis
        if ($personnel->thesesDirectees()->count() > 0) {
            return back()->with('error',
                'Impossible: ce personnel dirige des thèses.');
        }

        // Check if member of any jury
        if ($personnel->jurys()->count() > 0) {
            return back()->with('error',
                'Impossible: ce personnel est membre d\'un jury.');
        }
        $personnel = Personnel::findOrFail($id);
        $personnel->delete();

        return redirect()->route('personnels.index')
            ->with('success', 'Personnel supprimé!');
    }
}
