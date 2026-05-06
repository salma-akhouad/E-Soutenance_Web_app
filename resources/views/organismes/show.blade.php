<x-app-layout>
    <x-slot name="header">Organismes / Détails</x-slot>

    <div class="max-w-4xl mx-auto">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-[18px] font-semibold text-[#001429]">
                {{ $organisme->intitule_org }}
            </h1>
            <div class="flex gap-2">
                <a href="{{ route('organismes.edit', $organisme->cd_org) }}"
                   class="px-4 py-2 bg-amber-500 text-white text-[13px] rounded-lg hover:bg-amber-600 transition-colors">
                    Éditer
                </a>
                @if($organisme->personnels->count() === 0)
                    <form action="{{ route('organismes.destroy', $organisme->cd_org) }}" method="POST"
                          onsubmit="return confirm('Supprimer cet organisme?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 bg-red-500 text-white text-[13px] rounded-lg hover:bg-red-600 transition-colors">
                            Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Infos organisme --}}
        <div class="bg-white border border-[#E8EDF3] rounded-xl p-5 mb-4">
            <h2 class="text-[13px] font-semibold text-gray-400 uppercase tracking-wider mb-4">
                Informations
            </h2>
            <dl class="grid grid-cols-2 gap-3">
                <div class="flex justify-between text-[13px]">
                    <dt class="text-gray-400">Code</dt>
                    <dd class="font-mono text-blue-500 font-semibold">{{ $organisme->cd_org }}</dd>
                </div>
                <div class="flex justify-between text-[13px]">
                    <dt class="text-gray-400">Abréviation</dt>
                    <dd class="text-[#001429]">{{ $organisme->abrev_org ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between text-[13px]">
                    <dt class="text-gray-400">Intitulé</dt>
                    <dd class="text-[#001429]">{{ $organisme->intitule_org }}</dd>
                </div>
                <div class="flex justify-between text-[13px]">
                    <dt class="text-gray-400">Ville</dt>
                    <dd class="text-[#001429]">{{ $organisme->ville_org ?? 'N/A' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Liste personnels --}}
        <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E8EDF3] flex items-center justify-between">
                <h2 class="text-[14px] font-semibold text-[#001429]">
                    Personnels
                </h2>
                <span class="text-[12px] text-gray-400">
                    {{ $organisme->personnels->count() }} membre(s)
                </span>
            </div>

            @if($organisme->personnels->count() > 0)
                <table class="w-full text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E8EDF3] bg-[#F8FAFB]">
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Nom Complet</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8EDF3]">
                        @foreach($organisme->personnels as $p)
                            <tr class="hover:bg-[#F8FAFB] transition-colors">
                                <td class="px-4 py-3 font-medium text-[#001429]">
                                    {{ $p->civilite_per }} {{ $p->lib_pren_per }} {{ $p->lib_nom_per }}
                                </td>
                                <td class="px-4 py-3 text-gray-500">{{ $p->mail_per }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                        {{ $p->type_per === 'Interne' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                                        {{ $p->type_per }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($p->validee_per)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-green-50 text-green-600">Validé</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-600">En attente</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('personnels.show', $p->cd_per) }}"
                                       class="text-[12px] text-blue-500 hover:text-blue-700">Voir</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-5 py-10 text-center text-gray-400 text-[13px]">
                    Aucun personnel dans cet organisme.
                </div>
            @endif
        </div>

        <div class="mt-4">
            <a href="{{ route('organismes.index') }}"
               class="text-[13px] text-gray-400 hover:text-[#001429] transition-colors">
                ← Retour à la liste
            </a>
        </div>

    </div>
</x-app-layout>