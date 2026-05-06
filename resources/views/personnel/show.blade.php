<x-app-layout>
    <x-slot name="header">Personnels / Détails</x-slot>

    <div class="max-w-4xl mx-auto">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-[18px] font-semibold text-[#001429]">
                {{ $personnel->civilite_per }} {{ $personnel->lib_pren_per }} {{ $personnel->lib_nom_per }}
            </h1>
            <div class="flex gap-2">
                <a href="{{ route('personnels.edit', $personnel->cd_per) }}"
                   class="px-4 py-2 bg-amber-500 text-white text-[13px] rounded-lg hover:bg-amber-600 transition-colors">
                    Éditer
                </a>
                <form action="{{ route('personnels.destroy', $personnel->cd_per) }}" method="POST"
                      onsubmit="return confirm('Supprimer ce personnel?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 bg-red-500 text-white text-[13px] rounded-lg hover:bg-red-600 transition-colors">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">

            <div class="bg-white border border-[#E8EDF3] rounded-xl p-5">
                <h2 class="text-[13px] font-semibold text-gray-400 uppercase tracking-wider mb-4">
                    Informations Personnelles
                </h2>
                <dl class="space-y-3">
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">ID</dt>
                        <dd class="font-mono text-gray-600">{{ $personnel->cd_per }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Civilité</dt>
                        <dd class="text-[#001429]">{{ $personnel->civilite_per }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Nom</dt>
                        <dd class="text-[#001429] font-medium">{{ $personnel->lib_nom_per }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Prénom</dt>
                        <dd class="text-[#001429] font-medium">{{ $personnel->lib_pren_per }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Date Naissance</dt>
                        <dd class="text-[#001429]">{{ $personnel->date_nais_per?->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Téléphone</dt>
                        <dd class="text-[#001429]">{{ $personnel->tel_per }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white border border-[#E8EDF3] rounded-xl p-5">
                <h2 class="text-[13px] font-semibold text-gray-400 uppercase tracking-wider mb-4">
                    Informations Professionnelles
                </h2>
                <dl class="space-y-3">
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Email</dt>
                        <dd class="text-[#001429]">{{ $personnel->mail_per }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Email Inst.</dt>
                        <dd class="text-[#001429]">{{ $personnel->mail_inst ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Type</dt>
                        <dd>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                {{ $personnel->type_per === 'Interne' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                                {{ $personnel->type_per }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Organisme</dt>
                        <dd class="text-[#001429]">{{ $personnel->organisme->intitule_org ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Grade</dt>
                        <dd class="text-[#001429]">{{ $personnel->grade->intitule_gd ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <dt class="text-gray-400">Statut</dt>
                        <dd>
                            @if($personnel->validee_per)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-green-50 text-green-600">Validé</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-600">En attente</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

        </div>

        <div class="mt-4">
            <a href="{{ route('personnels.index') }}"
               class="text-[13px] text-gray-400 hover:text-[#001429] transition-colors">
                ← Retour à la liste
            </a>
        </div>

    </div>
</x-app-layout>