<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('demandes.index') }}" class="hover:text-[#001429] transition-colors">
            Demandes rapporteur
        </a>
        &rsaquo; <span class="font-semibold text-[#001429]">Modifier</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Modifier la demande
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">
            Modification de la demande
            <span class="font-mono font-bold text-[#001429] bg-blue-50 px-1.5 py-0.5 rounded text-[11px]">
                #{{ $demande->id_dem_rap }}
            </span>
        </p>
    </div>

    {{-- Thèse concernée — read only --}}
    <div class="flex items-center gap-3 mb-6 p-3 bg-gray-50 border border-gray-100 rounded-lg">
        <div>
            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide block mb-0.5">Thèse</span>
            <span class="font-mono text-[13px] font-bold text-[#001429]">{{ $demande->cd_ths }}</span>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg">
            <p class="text-[12px] font-semibold text-red-700 mb-1">Veuillez corriger les erreurs :</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li class="text-[12px] text-red-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('demandes.update', $demande->id_dem_rap) }}">
        @csrf
        @method('PUT')

        {{-- Rapporteur --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Rapporteur
                <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
            </label>
            <select name="cd_per_rapporteur"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                <option value="">-- Aucun --</option>
                @foreach($personnels as $personnel)
                    <option value="{{ $personnel->cd_per }}"
                            {{ old('cd_per_rapporteur', $demande->cd_per_rapporteur) == $personnel->cd_per ? 'selected' : '' }}>
                        {{ $personnel->civilite_per }} {{ $personnel->lib_nom_per }} {{ $personnel->lib_pren_per }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Date limite --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Date limite
                <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
            </label>
            <input type="date"
                   name="date_lim_dmrap"
                   value="{{ old('date_lim_dmrap', $demande->date_lim_dmrap?->format('Y-m-d')) }}"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
        </div>

        {{-- Statut --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Statut <span class="text-red-400">*</span>
            </label>
            <select name="statut"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('statut') border-red-300 @enderror"
                    required>
                <option value="envoye"      {{ old('statut', $demande->statut) == 'envoye'      ? 'selected' : '' }}>Envoyé</option>
                <option value="recu"        {{ old('statut', $demande->statut) == 'recu'        ? 'selected' : '' }}>Reçu</option>
                <option value="favorable"   {{ old('statut', $demande->statut) == 'favorable'   ? 'selected' : '' }}>Favorable</option>
                <option value="defavorable" {{ old('statut', $demande->statut) == 'defavorable' ? 'selected' : '' }}>Défavorable</option>
            </select>
            @error('statut')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Enregistrer les modifications
            </button>
            <a href="{{ route('demandes.index') }}"
               class="text-[12px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>
