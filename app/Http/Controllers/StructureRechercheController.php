<?php

namespace App\Http\Controllers;

use App\Models\StructureRecherche;
use Illuminate\Http\Request;

class StructureRechercheController extends Controller
{
    public function index()
    {
        $structures = StructureRecherche::all();
        return view('structures.index', compact('structures'));
    }

    public function create()
    {
        if (!auth()->user()->isDoyen() && !auth()->user()->isChargeGestion()) {
        abort(403);
    }
        return view('structures.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isDoyen() && !auth()->user()->isChargeGestion()) {
        abort(403);
    }
        $request->validate([
            'cd_sr'      => 'required|unique:structure_recherches',
            'libelle_sr' => 'required|string|max:200',
        ]);

        StructureRecherche::create($request->only(['cd_sr', 'libelle_sr']));
        return redirect()->route('structures.index')
                         ->with('success', 'Structure ajoutée avec succès !');
    }

    public function edit($id)
    {
        if (!auth()->user()->isDoyen() && !auth()->user()->isChargeGestion()) {
        abort(403);
    }
        $structure = StructureRecherche::findOrFail($id);
        return view('structures.edit', compact('structure'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->isDoyen() && !auth()->user()->isChargeGestion()) {
        abort(403);
    }
        $structure = StructureRecherche::findOrFail($id);
        $structure->update($request->only(['libelle_sr']));
        return redirect()->route('structures.index')
                         ->with('success', 'Structure modifiée avec succès !');
    }

    public function destroy($id)
    {
        if (!auth()->user()->isDoyen() && !auth()->user()->isChargeGestion()) {
        abort(403);
    }
        StructureRecherche::findOrFail($id)->delete();
        return redirect()->route('structures.index')
                         ->with('success', 'Structure supprimée !');
    }
}
