<?php

namespace App\Http\Controllers;

use App\Models\RoleJury;
use Illuminate\Http\Request;

class RoleJuryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rolesJury = RoleJury::all();

        return view('roles_jury.index', compact('rolesJury'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('roles_jury.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cd_roj' => ['required', 'string', 'max:10', 'unique:role_jurys,cd_roj'],
            'lib_roj' => ['required', 'string', 'max:100'],
            'lic_roj' => ['nullable', 'string', 'max:20'],
            'lib_roj_arb' => ['nullable', 'string', 'max:100'],
            'lic_roj_arb' => ['nullable', 'string', 'max:20'],
        ]);

        RoleJury::create([
            'cd_roj' => strtoupper($request->cd_roj),
            'lib_roj' => $request->lib_roj,
            'lic_roj' => $request->lic_roj,
            'lib_roj_arb' => $request->lib_roj_arb,
            'lic_roj_arb' => $request->lic_roj_arb,
            'tem_en_sve_roj' => $request->boolean('tem_en_sve_roj'),
        ]);

        return redirect()->route('roles-jury.index')
            ->with('success', 'Rôle jury créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        return redirect()->route('roles-jury.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rolesJury = RoleJury::findOrFail($id);

        return view('roles_jury.edit', compact('rolesJury'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rolesJury = RoleJury::findOrFail($id);

        $request->validate([
            'lib_roj' => ['required', 'string', 'max:100'],
            'lic_roj' => ['nullable', 'string', 'max:20'],
            'lib_roj_arb' => ['nullable', 'string', 'max:100'],
            'lic_roj_arb' => ['nullable', 'string', 'max:20'],
        ]);

        $rolesJury->update([
            'lib_roj' => $request->lib_roj,
            'lic_roj' => $request->lic_roj,
            'lib_roj_arb' => $request->lib_roj_arb,
            'lic_roj_arb' => $request->lic_roj_arb,
            'tem_en_sve_roj' => $request->boolean('tem_en_sve_roj'),
        ]);

        return redirect()->route('roles-jury.index')
            ->with('success', 'Rôle jury modifié.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rolesJury = RoleJury::findOrFail($id);
        $rolesJury->delete();

        return redirect()->route('roles-jury.index')
            ->with('success', 'Rôle jury supprimé.');
    }
}
