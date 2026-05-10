<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo;
        <a href="{{ route('roles.index') }}"
           class="hover:text-[#001429] transition-colors">Rôles</a>
        &rsaquo; <span class="font-semibold text-[#001429]">{{ $role->lib_role }}</span>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900"
                style="font-family:'Source Serif 4',Georgia,serif">
                {{ $role->lib_role }}
            </h1>
            <p class="text-[13px] text-gray-400 mt-1">
                Détail du rôle {{ $role->cd_role }}
            </p>
        </div>
        <a href="{{ route('roles.edit', $role->cd_role) }}"
           class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-4 py-2 rounded-lg transition-colors">
            Modifier
        </a>
    </div>

    {{-- Informations du rôle --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6 mb-6 max-w-2xl">

        <div class="mb-5">
            <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Code</p>
            <span class="font-mono text-[13px] bg-gray-100 px-2 py-1 rounded text-gray-700">
                {{ $role->cd_role }}
            </span>
        </div>

        <div class="mb-5">
            <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Libellé</p>
            <p class="text-[15px] text-gray-800 font-medium">{{ $role->lib_role }}</p>
        </div>

        <div>
            <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Privilèges</p>
            <p class="text-[14px] text-gray-600">{{ $role->privilege_role ?? '—' }}</p>
        </div>

    </div>

    {{-- Utilisateurs avec ce rôle --}}
    <div class="max-w-2xl">
        <h2 class="text-[15px] font-semibold text-gray-800 mb-3">
            Utilisateurs avec ce rôle
        </h2>

        <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
            <table class="w-full text-[13px]">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50">
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Nom</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Prénom</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($role->utilisateurs as $utilisateur)
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $utilisateur->nom_util }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $utilisateur->prenom_util }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $utilisateur->email_util }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-6 text-center text-gray-400">
                                Aucun utilisateur avec ce rôle.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Retour --}}
    <div class="mt-6">
        <a href="{{ route('roles.index') }}"
           class="text-[13px] font-medium text-gray-500 hover:text-gray-700 transition-colors">
            ← Retour à la liste
        </a>
    </div>

</x-app-layout>