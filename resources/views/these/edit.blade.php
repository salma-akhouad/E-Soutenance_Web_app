<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('theses.index') }}" class="hover:text-[#001429] transition-colors">Thèses</a>
        &rsaquo; <span class="font-semibold text-[#001429]">Modifier</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
            Modifier le dossier
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">
            Modification de la thèse
            <span class="font-mono font-bold text-[#001429] bg-blue-50 px-1.5 py-0.5 rounded text-[11px]">
                {{ $these->cd_ths }}
            </span>
        </p>
    </div>

    {{-- Code & État — toujours read-only, compact --}}
    <div class="flex items-center gap-3 mb-6 p-3 bg-gray-50 border border-gray-100 rounded-lg">
        <div>
            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide block mb-0.5">Code thèse</span>
            <span class="font-mono text-[13px] font-bold text-[#001429]">{{ $these->cd_ths }}</span>
        </div>
        <div class="w-px h-8 bg-gray-200"></div>
        <div>
            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide block mb-0.5">État
                actuel</span>
            @php
                $etatColors = [
                    'depose' => ['bg' => '#FEF9C3', 'text' => '#854D0E', 'label' => 'Déposé'],
                    'verifie' => ['bg' => '#DBEAFE', 'text' => '#1E40AF', 'label' => 'Vérifié'],
                    'valide' => ['bg' => '#DCFCE7', 'text' => '#166534', 'label' => 'Validé'],
                    'rapporteurs_designes' => [
                        'bg' => '#EDE9FE',
                        'text' => '#5B21B6',
                        'label' => 'Rapporteurs désignés',
                    ],
                    'rapports_recus' => ['bg' => '#CCFBF1', 'text' => '#0F766E', 'label' => 'Rapports reçus'],
                    'soutenance_planifiee' => [
                        'bg' => '#E0F2FE',
                        'text' => '#0369A1',
                        'label' => 'Soutenance planifiée',
                    ],
                    'soutenu' => ['bg' => '#F0FDF4', 'text' => '#16A34A', 'label' => 'Soutenu'],
                    'cloture' => ['bg' => '#F1F5F9', 'text' => '#64748B', 'label' => 'Clôturé'],
                ];
                $etat = $etatColors[$these->eta_ths] ?? [
                    'bg' => '#F1F5F9',
                    'text' => '#64748B',
                    'label' => $these->eta_ths,
                ];
            @endphp
            <span class="text-[12px] font-semibold px-2 py-0.5 rounded"
                style="background:{{ $etat['bg'] }};color:{{ $etat['text'] }}">
                {{ $etat['label'] }}
            </span>
        </div>
    </div>

    <form action="{{ route('theses.update', $these->cd_ths) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ════════════════════════════════════════════════ --}}
        {{-- GEST — peut modifier tous les champs principaux --}}
        {{-- ════════════════════════════════════════════════ --}}
        @if (auth()->user()->isChargeGestion())

            {{-- Sujet --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                    Sujet de la thèse <span class="text-red-400">*</span>
                </label>
                <textarea name="sjt_ths" rows="3" maxlength="250"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('sjt_ths') border-red-300 @enderror">{{ old('sjt_ths', $these->sjt_ths) }}</textarea>
                @error('sjt_ths')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Directeur --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                    Directeur de thèse <span class="text-red-400">*</span>
                </label>
                <select name="personnel_dir"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('personnel_dir') border-red-300 @enderror">
                    <option value="">-- Sélectionner --</option>
                    @foreach ($personnels as $p)
                        <option value="{{ $p->cd_per }}"
                            {{ old('personnel_dir', $these->personnel_dir) === $p->cd_per ? 'selected' : '' }}>
                            {{ $p->civilite_per }} {{ $p->lib_nom_per }} {{ $p->lib_pren_per }}
                        </option>
                    @endforeach
                </select>
                @error('personnel_dir')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Co-directeur --}}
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
                            {{ old('personnel_co_dir', $these->personnel_co_dir) === $p->cd_per ? 'selected' : '' }}>
                            {{ $p->civilite_per }} {{ $p->lib_nom_per }} {{ $p->lib_pren_per }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Formation --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                    Formation doctorale <span class="text-red-400">*</span>
                </label>
                <select name="cd_form"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_form') border-red-300 @enderror">
                    <option value="">-- Sélectionner --</option>
                    @foreach ($formations as $formation)
                        <option value="{{ $formation->cd_form }}"
                            {{ old('cd_form', $these->cd_form) === $formation->cd_form ? 'selected' : '' }}>
                            {{ $formation->intitule_form }}
                        </option>
                    @endforeach
                </select>
                @error('cd_form')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Structure de recherche --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                    Structure de recherche
                    <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
                </label>
                <select name="cd_sr"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                    <option value="">-- Aucune --</option>
                    @foreach ($structures as $sr)
                        <option value="{{ $sr->cd_sr }}"
                            {{ old('cd_sr', $these->cd_sr) === $sr->cd_sr ? 'selected' : '' }}>
                            {{ $sr->libelle_sr }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Code Apogée --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                    Code Apogée du doctorant
                    <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
                </label>
                <input type="text" name="cd_apoges" value="{{ old('cd_apoges', $these->cd_apoges) }}" maxlength="20"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
            </div>

        @endif

        {{-- ════════════════════════════════════════════════════════════ --}}
        {{-- DIR — peut uniquement proposer le lieu de soutenance        --}}
        {{-- Tous les autres champs sont gérés par le GEST               --}}
        {{-- ════════════════════════════════════════════════════════════ --}}
        @if (auth()->user()->isDirecteur())
            <div class="mb-5 p-4 bg-blue-50 border border-blue-100 rounded-lg">
                <p class="text-[12px] text-blue-700">
                    En tant que directeur, vous pouvez uniquement proposer le lieu de soutenance.
                    Les autres informations sont gérées par le chargé de gestion.
                </p>
            </div>

            {{-- Lieu de soutenance --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                    Lieu de soutenance proposé
                    <span class="text-[11px] text-gray-400 font-normal ml-1">(optionnel)</span>
                </label>
                <input type="text" name="lib_cmt_leu_sou_ths"
                    value="{{ old('lib_cmt_leu_sou_ths', $these->lib_cmt_leu_sou_ths) }}"
                    placeholder="ex: Salle de conférence A, Bâtiment principal..." maxlength="200"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                <p class="text-[11px] text-gray-400 mt-1">
                    Cette proposition sera confirmée lors de la planification de la soutenance.
                </p>
            </div>
        @endif

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Enregistrer les modifications
            </button>
            <a href="{{ route('theses.show', $these->cd_ths) }}"
                class="text-[12px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>
