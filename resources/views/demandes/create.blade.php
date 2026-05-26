<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('demandes.index') }}" class="hover:text-[#001429] transition-colors">
            Demandes rapporteur
        </a>
        &rsaquo; <span class="font-semibold text-[#001429]">Nouvelle demande</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Nouvelle demande rapporteur
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">
            Créer une demande de rapport pour une thèse
        </p>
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

    <form method="POST" action="{{ route('demandes.store') }}">
        @csrf

        {{-- Thèse --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Thèse <span class="text-red-400">*</span>
            </label>
            <select name="cd_ths"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_ths') border-red-300 @enderror"
                    required>
                <option value="">-- Choisir une thèse --</option>
                @foreach($theses as $these)
                    <option value="{{ $these->cd_ths }}"
                            {{ old('cd_ths') == $these->cd_ths ? 'selected' : '' }}>
                        {{ $these->cd_ths }} — {{ Str::limit($these->sjt_ths, 50) }}
                    </option>
                @endforeach
            </select>
            @error('cd_ths')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Code Apogée --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Code Apogée <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="cd_apoges"
                   value="{{ old('cd_apoges') }}"
                   placeholder="ex: 12345678"
                   maxlength="30"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_apoges') border-red-300 @enderror"
                   required>
            @error('cd_apoges')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Rapporteur --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Rapporteur
                <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
            </label>
            <select name="cd_per_rapporteur"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                <option value="">-- Choisir un rapporteur --</option>
                @foreach($personnels as $personnel)
                    <option value="{{ $personnel->cd_per }}"
                            {{ old('cd_per_rapporteur') == $personnel->cd_per ? 'selected' : '' }}>
                        {{ $personnel->civilite_per }} {{ $personnel->lib_nom_per }} {{ $personnel->lib_pren_per }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Date de demande --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Date de demande <span class="text-red-400">*</span>
            </label>
            <input type="date"
                   name="date_dmrap"
                   value="{{ old('date_dmrap') }}"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('date_dmrap') border-red-300 @enderror"
                   required>
            @error('date_dmrap')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Date limite --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Date limite
                <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
            </label>
            <input type="date"
                   name="date_lim_dmrap"
                   value="{{ old('date_lim_dmrap') }}"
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
                <option value="envoye"      {{ old('statut') == 'envoye'      ? 'selected' : '' }}>Envoyé</option>
                <option value="recu"        {{ old('statut') == 'recu'        ? 'selected' : '' }}>Reçu</option>
                <option value="favorable"   {{ old('statut') == 'favorable'   ? 'selected' : '' }}>Favorable</option>
                <option value="defavorable" {{ old('statut') == 'defavorable' ? 'selected' : '' }}>Défavorable</option>
            </select>
            @error('statut')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Enregistrer
            </button>
            <a href="{{ route('demandes.index') }}"
               class="text-[12px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>
