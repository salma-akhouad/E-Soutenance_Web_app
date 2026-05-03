<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo;
        <span class="font-semibold text-[#001429]">Rôles</span>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900"
                style="font-family:'Source Serif 4',Georgia,serif">
                Rôles utilisateurs
            </h1>
            <p class="text-[13px] text-gray-400 mt-1">
                Gérer les rôles et leurs privilèges dans le système
            </p>
        </div>
        <a href="{{ route('roles.create') }}"
           class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-4 py-2 rounded-lg transition-colors">
            + Nouveau rôle
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-[13px] text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
        <table class="w-full text-[13px]">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Code</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Libellé</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Privilèges</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3">
                            <span class="font-mono text-[12px] bg-gray-100 px-2 py-0.5 rounded text-gray-700">
                                {{ $role->cd_role }}
                            </span>
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-800">
                            {{ $role->lib_role }}
                        </td>
                        <td class="px-5 py-3 text-gray-500">
                            {{ $role->privilege_role ?? '—' }}
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('roles.show', $role->cd_role) }}"
                                   class="text-[12px] font-medium text-gray-600 hover:text-[#001429] border border-gray-200 hover:border-[#001429] px-3 py-1 rounded-lg transition-colors">
                                    Voir
                                </a>
                                <a href="{{ route('roles.edit', $role->cd_role) }}"
                                   class="text-[12px] font-medium text-gray-600 hover:text-[#001429] border border-gray-200 hover:border-[#001429] px-3 py-1 rounded-lg transition-colors">
                                    Éditer
                                </a>
                                <form action="{{ route('roles.destroy', $role->cd_role) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Supprimer ce rôle ?')"
                                            class="text-[12px] font-medium text-red-500 hover:text-red-700 border border-red-200 hover:border-red-400 px-3 py-1 rounded-lg transition-colors">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-gray-400 text-[13px]">
                            Aucun rôle enregistré.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>