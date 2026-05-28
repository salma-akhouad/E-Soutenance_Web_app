<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Désigner les rapporteurs</span>
    </x-slot>

    <div class="mb-5">
        <h1 class="text-[18px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Désignation officielle des rapporteurs
        </h1>
        <p class="text-[12px] text-gray-400 mt-0.5">
            Sélectionnez exactement 3 rapporteurs parmi les propositions du directeur
        </p>
    </div>

    {{-- Règles --}}
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5">
        <p class="text-[13px] font-semibold text-blue-800 mb-2">Règles de désignation :</p>
        <ul class="text-[12px] text-blue-700 space-y-1">
            <li>• Vous devez sélectionner exactement 3 rapporteurs</li>
            <li>• Au moins 2 doivent être externes à la FSTM</li>
            <li>• Les rapporteurs désignés recevront un email de notification automatique</li>
            <li>• La thèse passera automatiquement à l'état "Rapporteurs désignés"</li>
        </ul>
    </div>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
            <p class="text-[13px] text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
            <p class="text-[13px] text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('demandes.store') }}" method="POST">
        @csrf

        {{-- Sélection de la thèse --}}
        <div class="bg-white border border-gray-100 rounded-xl p-5 mb-4">
            <p class="text-[13px] font-semibold text-gray-800 mb-3">Thèse concernée</p>
            <select name="cd_ths" id="cd_ths"
        class="w-full text-[13px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]"
        onchange="window.location.href='{{ route('demandes.create') }}?cd_ths=' + this.value">
                <option value="">-- Sélectionner une thèse --</option>
                @foreach($theses as $these)
                    <option value="{{ $these->cd_ths }}"
                            {{ request('cd_ths') == $these->cd_ths ? 'selected' : '' }}>
                        {{ $these->cd_ths }} — {{ Str::limit($these->sjt_ths, 50) }}
                        (Dir. {{ $these->directeur->lib_nom_per ?? '—' }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Propositions du directeur --}}
        @if(request('cd_ths'))
            @php
                $theseSelectionnee = $theses->firstWhere('cd_ths', request('cd_ths'));
            @endphp

            @if($theseSelectionnee && $theseSelectionnee->propositionsRapporteurs->count() > 0)
                <div class="bg-white border border-gray-100 rounded-xl overflow-hidden mb-4">
                    <div class="px-5 py-4 border-b border-gray-50">
                        <p class="text-[13px] font-semibold text-gray-800">
                            Propositions du directeur
                            ({{ $theseSelectionnee->propositionsRapporteurs->count() }} candidats)
                        </p>
                        <p class="text-[11px] text-gray-400 mt-0.5">
                            Cochez exactement 3 rapporteurs
                        </p>
                    </div>

                    @foreach($theseSelectionnee->propositionsRapporteurs as $proposition)
                        @php $personnel = $proposition->personnel; @endphp
                        <div class="flex items-center gap-3 px-5 py-3 border-b border-gray-50 last:border-0 hover:bg-gray-50">
                            <input type="checkbox"
                                   name="rapporteurs[]"
                                   value="{{ $personnel->cd_per }}"
                                   id="rapp_{{ $personnel->cd_per }}"
                                   class="w-4 h-4 accent-[#001429]">
                            <label for="rapp_{{ $personnel->cd_per }}" class="flex-1 cursor-pointer">
                                <p class="text-[13px] font-medium text-gray-800">
                                    {{ $personnel->civilite_per }}
                                    {{ $personnel->lib_nom_per }}
                                    {{ $personnel->lib_pren_per }}
                                </p>
                                <p class="text-[11px] text-gray-400 mt-0.5">
                                    {{ $personnel->drpp ?? '—' }} •
                                    <span class="{{ $personnel->tem_type_per == 1 ? 'text-blue-600' : 'text-green-600' }} font-medium">
                                        {{ $personnel->tem_type_per == 1 ? 'Interne FSTM' : 'Externe' }}
                                    </span>
                                </p>
                            </label>
                        </div>
                    @endforeach
                </div>

                {{-- Date limite --}}
                <div class="bg-white border border-gray-100 rounded-xl p-5 mb-4">
                    <p class="text-[13px] font-semibold text-gray-800 mb-3">Date limite de retour des rapports</p>
                    <input type="date"
                           name="date_lim_dmrap"
                           min="{{ now()->addDays(30)->format('Y-m-d') }}"
                           class="text-[13px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]">
                    <p class="text-[11px] text-gray-400 mt-1.5">Minimum 30 jours à partir d'aujourd'hui</p>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-6 py-2.5 rounded-lg transition-colors">
                        Désigner les 3 rapporteurs →
                    </button>
                    <a href="{{ route('demandes.index') }}"
                       class="text-[13px] text-gray-500 border border-gray-200 px-6 py-2.5 rounded-lg hover:border-[#001429] transition-colors">
                        Annuler
                    </a>
                </div>

            @else
                <div class="bg-amber-50 border border-amber-100 rounded-xl p-5">
                    <p class="text-[13px] text-amber-700">
                        Le directeur de cette thèse n'a pas encore soumis ses propositions de rapporteurs.
                    </p>
                </div>
            @endif
        @endif

    </form>

</x-app-layout>