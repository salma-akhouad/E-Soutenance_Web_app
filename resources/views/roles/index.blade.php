<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo;
        <span class="font-semibold text-[#001429]">Rôles</span>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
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

    @if (session('success'))
        <div
            class="mb-5 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[12px] text-green-700">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div
            class="mb-5 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg text-[12px] text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden" x-data="{ open: false, roleCode: '', roleLabel: '' }">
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
                                <button
                                    @click="open = true; roleCode = '{{ $role->cd_role }}'; roleLabel = '{{ $role->lib_role }}'"
                                    class="text-[12px] font-medium text-red-500 hover:text-red-700 border border-red-200 hover:border-red-400 px-3 py-1 rounded-lg transition-colors">
                                    Supprimer
                                </button>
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
        {{-- Modal suppression --}}
        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center" style="display:none"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-[#001429]/20 backdrop-blur-sm" @click="open = false"></div>
            <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-7 max-w-sm w-full mx-4 z-10"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">
                <h3
                    style="font-family:'Source Serif 4',Georgia,serif;font-size:16px;font-weight:600;color:#001429;margin-bottom:8px">
                    Supprimer ce rôle
                </h3>
                <p style="font-size:13px;color:#64748B;margin-bottom:6px;line-height:1.6">
                    Confirmez-vous la suppression du rôle
                    <span class="font-mono font-bold text-[#001429]" x-text="roleCode"></span>
                    — <span x-text="roleLabel"></span> ?
                </p>
                <p style="font-size:11px;color:#EF4444;margin-bottom:24px">
                    Cette action est irréversible.
                </p>
                <div class="flex gap-3 justify-end">
                    <button @click="open = false"
                        class="text-[12px] font-medium text-gray-500 border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                        Annuler
                    </button>
                    <form x-ref="deleteForm" :action="'/roles/' + roleCode" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-[12px] font-semibold text-white bg-[#001429] hover:bg-[#002244] px-4 py-2 rounded-lg transition-colors">
                            Confirmer
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
    </div>

</x-app-layout>
