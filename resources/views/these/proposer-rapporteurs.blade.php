<x-app-layout>
    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Proposer des rapporteurs</span>
    </x-slot>

    <div class="mb-5">
        <h1 class="text-[18px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Proposition de rapporteurs
        </h1>
        <p class="text-[12px] text-gray-400 mt-0.5">
            {{ $these->cd_ths }} — {{ Str::limit($these->sjt_ths, 60) }}
        </p>
    </div>

    {{-- Règles --}}
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5">
        <p class="text-[13px] font-semibold text-blue-800 mb-2">Règles de proposition :</p>
        <ul class="text-[12px] text-blue-700 space-y-1">
            <li>• Proposez exactement 5 rapporteurs</li>
            <li>• Au moins 2 rapporteurs doivent être externes à la FSTM</li>
            <li>• Au moins 1 rapporteur doit être interne à la FSTM</li>
            <li>• La doyenne sélectionnera 3 rapporteurs parmi vos propositions</li>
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

    {{-- Propositions existantes --}}
    @if($propositions->count() > 0)
        <div class="bg-white border border-gray-100 rounded-xl p-5 mb-4">
            <p class="text-[13px] font-semibold text-gray-800 mb-3">
                Propositions actuelles ({{ $propositions->count() }}/5)
            </p>
            @foreach($propositions as $prop)
                <div class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
                    <div class="w-7 h-7 rounded-lg bg-[#001429] flex items-center justify-center flex-shrink-0">
                        <span class="text-[9px] font-bold text-white">
                            {{ strtoupper(substr($prop->personnel->lib_nom_per, 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <p class="text-[12px] font-medium text-gray-800">
                            {{ $prop->personnel->lib_nom_per }} {{ $prop->personnel->lib_pren_per }}
                        </p>
                        <p class="text-[10px] text-gray-400">
                            {{ $prop->personnel->type_per == 'I' ? 'Interne FSTM' : 'Externe' }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Formulaire --}}
    <form action="{{ route('theses.soumettre-propositions', $these->cd_ths) }}" method="POST">
        @csrf
        <div class="bg-white border border-gray-100 rounded-xl overflow-hidden mb-4">
            <div class="px-5 py-4 border-b border-gray-50">
                <p class="text-[13px] font-semibold text-gray-800">
                    Sélectionner les rapporteurs proposés
                </p>
                <p class="text-[11px] text-gray-400 mt-0.5">
                    Cochez exactement 5 personnels
                </p>
            </div>

            {{-- Barre de recherche --}}
            <div class="px-5 py-3 border-b border-gray-100">
                <input type="text" id="searchPersonnel"
                       placeholder="Rechercher par nom..."
                       class="w-full text-[12px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]"
                       onkeyup="filterPersonnel()">
            </div>

            {{-- Liste scrollable --}}
            <div style="max-height:350px;overflow-y:auto">
                @foreach($personnels as $personnel)
                    <div class="flex items-center gap-3 px-5 py-3 border-b border-gray-50 last:border-0 hover:bg-gray-50 personnel-item"
                         data-name="{{ strtolower($personnel->lib_nom_per . ' ' . $personnel->lib_pren_per) }}">
                        <input type="checkbox"
                               name="rapporteurs[]"
                               value="{{ $personnel->cd_per }}"
                               id="per_{{ $personnel->cd_per }}"
                               {{ $propositions->pluck('cd_per')->contains($personnel->cd_per) ? 'checked' : '' }}
                               class="w-4 h-4 accent-[#001429]">
                        <label for="per_{{ $personnel->cd_per }}" class="flex-1 cursor-pointer">
                            <p class="text-[13px] font-medium text-gray-800">
                                {{ $personnel->civilite_per }} {{ $personnel->lib_nom_per }} {{ $personnel->lib_pren_per }}
                            </p>
                            <p class="text-[11px] text-gray-400">
                                {{ $personnel->drpp ?? '—' }} •
                               <span class="{{ $personnel->type_per == 'I' ? 'text-blue-600' : 'text-green-600' }}">
    {{ $personnel->type_per == 'I' ? 'Interne FSTM' : 'Externe' }}
</span>
                            </p>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-6 py-2.5 rounded-lg transition-colors">
                Soumettre les propositions
            </button>
            <a href="{{ route('theses.show', $these->cd_ths) }}"
               class="text-[13px] text-gray-500 border border-gray-200 px-6 py-2.5 rounded-lg hover:border-[#001429] transition-colors">
                Annuler
            </a>
        </div>
    </form>

    <script>
    function filterPersonnel() {
        const val = document.getElementById('searchPersonnel').value.toLowerCase();
        document.querySelectorAll('.personnel-item').forEach(item => {
            item.style.display = item.dataset.name.includes(val) ? '' : 'none';
        });
    }
    </script>

</x-app-layout>