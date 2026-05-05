<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('theses.index') }}" class="hover:text-[#001429] transition-colors">Thèses</a>
        &rsaquo; <span class="font-semibold text-[#001429]">Nouvelle thèse</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
            Créer un dossier de thèse
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">
            Encoder le dossier physique reçu du doctorant
        </p>
    </div>

    <form action="{{ route('theses.store') }}" method="POST">
        @csrf

        {{-- Sujet de la thèse --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Sujet de la thèse <span class="text-red-400">*</span>
            </label>
            <textarea name="sjt_ths" rows="3" maxlength="250" placeholder="Intitulé complet du sujet de recherche..."
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('sjt_ths') border-red-300 @enderror">{{ old('sjt_ths') }}</textarea>
            @error('sjt_ths')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Directeur de thèse --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Directeur de thèse <span class="text-red-400">*</span>
            </label>
            <select name="personnel_dir"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('personnel_dir') border-red-300 @enderror">
                <option value="">-- Sélectionner un directeur --</option>
                @foreach ($personnels as $p)
                    <option value="{{ $p->cd_per }}" {{ old('personnel_dir') === $p->cd_per ? 'selected' : '' }}>
                        {{ $p->civilite_per }} {{ $p->lib_nom_per }} {{ $p->lib_pren_per }}
                    </option>
                @endforeach
            </select>
            @error('personnel_dir')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Co-directeur (optionnel) --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Co-directeur
                <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
            </label>
            <select name="personnel_co_dir"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                <option value="">-- Aucun --</option>
                @foreach ($personnels as $p)
                    <option value="{{ $p->cd_per }}"
                        {{ old('personnel_co_dir') === $p->cd_per ? 'selected' : '' }}>
                        {{ $p->civilite_per }} {{ $p->lib_nom_per }} {{ $p->lib_pren_per }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Formation doctorale --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Formation doctorale <span class="text-red-400">*</span>
            </label>
            <select name="cd_form"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_form') border-red-300 @enderror">
                <option value="">-- Sélectionner une formation --</option>
                @foreach ($formations as $formation)
                    <option value="{{ $formation->cd_form }}"
                        {{ old('cd_form') === $formation->cd_form ? 'selected' : '' }}>
                        {{ $formation->intitule_form }}
                    </option>
                @endforeach
            </select>
            @error('cd_form')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Structure de recherche --}}
        {{-- $structures vient du controller — Personnel::orderBy('libelle_sr')->get() --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Structure de recherche
                <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
            </label>
            <select name="cd_sr"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                <option value="">-- Aucune --</option>
                @foreach ($structures as $sr)
                    <option value="{{ $sr->cd_sr }}" {{ old('cd_sr') === $sr->cd_sr ? 'selected' : '' }}>
                        {{ $sr->libelle_sr }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Code Apogée du doctorant --}}
        {{-- Toujours visible — seul GEST accède à cette page --}}
        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Code Apogée du doctorant
                <span class="text-[11px] text-red-400 font-normal ml-1">*</span>
            </label>
            <input type="text" name="cd_apoges" value="{{ old('cd_apoges') }}"
                maxlength="20"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_apoges') border-red-300 @enderror">
            @error('cd_apoges')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Créer le dossier
            </button>
            <a href="{{ route('theses.index') }}"
                class="text-[12px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>
