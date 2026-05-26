<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // Affiche la liste de tous les rôles
    public function index()
    {
        $roles = Role::all();

        return view('roles.index', ['roles' => $roles]);
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('roles.create');
    }

    // Enregistre le nouveau rôle en base
    public function store(Request $request)
    {
        $request->validate([
            'cd_role' => ['required', 'string', 'max:10', 'unique:roles,cd_role'],
            'lib_role' => ['required', 'string', 'max:100'],
            'privilege_role' => ['nullable', 'string', 'max:255'],
        ]);

        Role::create([
            'cd_role' => strtoupper($request->cd_role),
            'lib_role' => $request->lib_role,
            'privilege_role' => $request->privilege_role,
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Rôle créé avec succès.');
    }

    // Affiche le détail d'un rôle
    public function show(Role $role)
    {
        return view('roles.show', ['role' => $role]);
    }

    // Affiche le formulaire de modification
    public function edit(Role $role)
    {
        return view('roles.edit', ['role' => $role]);
    }

    // Enregistre les modifications
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'lib_role' => ['required', 'string', 'max:100'],
        ]);

        $role->update([
            'lib_role' => $request->lib_role,
            'privilege_role' => $request->privilege_role,
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Rôle modifié avec succès.');
    }

    // Supprime un rôle
    public function destroy(Role $role)
    {
        if ($role->utilisateurs()->count() > 0) {
            return back()->with('error',
                'Impossible de supprimer ce rôle : des utilisateurs y sont associés.');
        }
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Rôle supprimé.');
    }
}
