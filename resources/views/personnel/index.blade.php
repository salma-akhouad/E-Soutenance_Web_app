<x-app-layout>
    <x-slot name="header">Personnels</x-slot>

    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-5">
            <h1 class="text-[18px] font-semibold text-[#001429]">Liste des Personnels</h1>
            <a href="{{ route('personnels.create') }}"
               class="px-4 py-2 bg-[#001429] text-white text-[13px] rounded-lg hover:bg-[#002a4d] transition-colors">
                + Ajouter
            </a>
        </div>

        <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
            <table class="w-full text-[13px]">
                <thead>
                    <tr class="border-b border-[#E8EDF3] bg-[#F8FAFB]">
                        <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Nom Complet</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Organisme</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($personnels as $p)
                        <tr class="hover:bg-[#F8FAFB] transition-colors">
                            <td class="px-4 py-3 text-gray-400 font-mono text-[12px]">{{ $p->cd_per }}</td>
                            <td class="px-4 py-3 font-medium text-[#001429]">{{ $p->civilite_per }} {{ $p->lib_pren_per }} {{ $p->lib_nom_per }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $p->mail_per }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                    {{ $p->type_per === 'Interne' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                                    {{ $p->type_per }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $p->organisme->abrev_org ?? 'N/A' }}</td>
                            <td class="px-4 py-3">
                                @if($p->validee_per)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-green-50 text-green-600">Validé</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-600">En attente</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 justify-end">
                                    <a href="{{ route('personnels.show', $p->cd_per) }}"
                                       class="text-[12px] text-blue-500 hover:text-blue-700">Voir</a>
                                    <a href="{{ route('personnels.edit', $p->cd_per) }}"
                                       class="text-[12px] text-amber-500 hover:text-amber-700">Éditer</a>
                                    <form action="{{ route('personnels.destroy', $p->cd_per) }}" method="POST"
                                          onsubmit="return confirm('Supprimer ce personnel?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-[12px] text-red-400 hover:text-red-600">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-400 text-[13px]">
                                Aucun personnel trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $personnels->links() }}
        </div>

    </div>
</x-app-layout>