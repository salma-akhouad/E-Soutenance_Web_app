<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    // Affiche le formulaire de création de compte
    public function create(): View
    {
        $roles = Role::all();
        return view('auth.register', compact('roles'));
    }

    // Crée le compte utilisateur
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom_util'          => ['required', 'string', 'max:100'],
            'prenom_util'       => ['required', 'string', 'max:100'],
            'email_util'        => ['required', 'email', 'max:150', 'unique:utilisateurs,email_util'],
            'cd_role'           => ['required', 'exists:roles,cd_role'],
            'mot_de_passe_util' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'nom_util'          => $request->nom_util,
            'prenom_util'       => $request->prenom_util,
            'email_util'        => $request->email_util,
            'cd_role'           => $request->cd_role,
            'mot_de_passe_util' => Hash::make($request->mot_de_passe_util),
        ]);

        return redirect()->route('roles.index')
                         ->with('success', 'Compte créé avec succès.');
    }
}