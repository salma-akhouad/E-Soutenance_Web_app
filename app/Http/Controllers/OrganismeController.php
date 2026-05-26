<?php

namespace App\Http\Controllers;

use App\Models\Organisme;
use Illuminate\Http\Request;

class OrganismeController extends Controller
{
    public function index()
    {
        $organismes = Organisme::withCount('personnels')->paginate(10);
        return view('organismes.index', compact('organismes'));
    }

    public function create()
    {
        return view('organismes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cd_org'       => 'required|string|max:10|unique:organismes,cd_org',
            'abrev_org'    => 'required|string|max:20|unique:organismes,abrev_org',
            'intitule_org' => 'required|string|max:255',
            'ville_org'    => 'required|string|max:100',
        ]);

        Organisme::create($validated);

        return redirect()->route('organismes.index')
                         ->with('success', 'Organisme créé!');
    }

    public function show($id)
    {
        $organisme = Organisme::with('personnels')->findOrFail($id);
        return view('organismes.show', compact('organisme'));
    }

    public function edit($id)
    {
        $organisme = Organisme::findOrFail($id);
        return view('organismes.edit', compact('organisme'));
    }

    public function update(Request $request, $id)
    {
        $organisme = Organisme::findOrFail($id);

        $validated = $request->validate([
            'abrev_org'    => 'required|string|max:20|unique:organismes,abrev_org,' . $id . ',cd_org',
            'intitule_org' => 'required|string|max:255',
            'ville_org'    => 'required|string|max:100',
        ]);

        $organisme->update($validated);

        return redirect()->route('organismes.show', $organisme->cd_org)
                         ->with('success', 'Organisme mis à jour!');
    }

    public function destroy($id)
    {
        $organisme = Organisme::findOrFail($id);

        if ($organisme->personnels()->count() > 0) {
            return back()->with('error', 'Impossible: cet organisme a des personnels associés!');
        }

        $organisme->delete();

        return redirect()->route('organismes.index')
                         ->with('success', 'Organisme supprimé!');
    }
}
