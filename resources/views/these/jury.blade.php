<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('theses.index') }}"
           class="hover:text-[#001429] transition-colors">Thèses</a>
        &rsaquo;
        <a href="{{ route('theses.show', $these->cd_ths) }}"
           class="hover:text-[#001429] transition-colors">{{ $these->cd_ths }}</a>
        &rsaquo; <span class="font-semibold text-[#001429]">Composition du jury</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Composer le jury de soutenance
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">
            Désigner les membres du jury et planifier la date de soutenance
        </p>
    </div>

    {{-- Rappel de la thèse --}}
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-6">
        <div class="text-[11px] text-blue-400 uppercase tracking-wide mb-1">Thèse concernée</div>
        <div class="text-[14px] font-semibold text-[#001429]">{{ $these->sjt_ths }}</div>
        <div class="text-[12px] text-blue-600 mt-1">
            <span class="font-mono">{{ $these->cd_ths }}</span>
            &mdash;
            {{ $these->directeur?->civilite_per }}
            {{ $these->directeur?->lib_nom_per }}
            {{ $these->directeur?->lib_pren_per }}
        </div>
    </div>

    {{-- Erreurs de validation --}}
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

    <form action="{{ route('theses.confirmerJury', $these->cd_ths) }}" method="POST">
        @csrf

        {{-- MEMBRES DU JURY — ajout dynamique      --}}
        <div class="bg-white border border-[#E8EDF3] rounded-xl p-5 mb-5"
             x-data="{
                membres: [{ cd_per: '', cd_roj: '' }],
                ajouterMembre() {
                    this.membres.push({ cd_per: '', cd_roj: '' });
                },
                supprimerMembre(index) {
                    if (this.membres.length > 1) {
                        this.membres.splice(index, 1);
                    }
                }
             }">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-[13px] font-bold text-gray-500 uppercase tracking-wide">
                    Membres du jury
                </h2>
                <button type="button"
                        @click="ajouterMembre()"
                        class="text-[11px] font-semibold text-[#001429] border border-blue-100 bg-white hover:bg-blue-50 px-3 py-1.5 rounded-lg transition-colors">
                    + Ajouter un membre
                </button>
            </div>

            {{-- Ligne d'en-tête --}}
            <div class="grid grid-cols-[1fr_160px_32px] gap-3 mb-2 px-1">
                <div class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide">Personnel</div>
                <div class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide">Rôle dans le jury</div>
                <div></div>
            </div>

            {{-- Lignes dynamiques --}}
            <template x-for="(membre, index) in membres" :key="index">
                <div class="grid grid-cols-[1fr_160px_32px] gap-3 mb-3 items-center">

                    {{-- Dropdown personnel --}}
                    <select :name="'membres[' + index + '][cd_per]'"
                            x-model="membre.cd_per"
                            class="border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                        <option value="">-- Sélectionner --</option>
                        @foreach($personnels as $p)
                            <option value="{{ $p->cd_per }}">
                                {{ $p->civilite_per }} {{ $p->lib_nom_per }} {{ $p->lib_pren_per }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Dropdown rôle jury --}}
                    <select :name="'membres[' + index + '][cd_roj]'"
                            x-model="membre.cd_roj"
                            class="border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                        <option value="">-- Rôle --</option>
                        @foreach($rolesJury as $role)
                            <option value="{{ $role->cd_roj }}">{{ $role->lib_roj }}</option>
                        @endforeach
                    </select>

                    {{-- Bouton supprimer --}}
                    <button type="button"
                            @click="supprimerMembre(index)"
                            x-show="membres.length > 1"
                            class="w-8 h-8 flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors text-[16px]">
                        ✕
                    </button>
                    <div x-show="membres.length === 1" class="w-8 h-8"></div>

                </div>
            </template>

            <p class="text-[11px] text-gray-400 mt-2">
                Minimum 3 membres requis. Chaque membre doit avoir un rôle distinct.
            </p>
        </div>

        {{-- ═══════════════════════════════════════ --}}
        {{-- DATE ET LIEU DE SOUTENANCE             --}}
        {{-- ═══════════════════════════════════════ --}}
        <div class="bg-white border border-[#E8EDF3] rounded-xl p-5 mb-5">
            <h2 class="text-[13px] font-bold text-gray-500 uppercase tracking-wide mb-4">
                Planification de la soutenance
            </h2>

            <div class="grid grid-cols-2 gap-5">

                {{-- Date de soutenance --}}
                <div>
                    <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                        Date de soutenance <span class="text-red-400">*</span>
                    </label>
                    <input type="date"
                           name="date_sou_ths"
                           value="{{ old('date_sou_ths') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('date_sou_ths') border-red-300 @enderror">
                    @error('date_sou_ths')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-gray-400 mt-1">
                        Minimum 20 jours après le dernier rapport favorable.
                    </p>
                </div>

                {{-- Lieu de soutenance --}}
                <div>
                    <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                        Lieu de soutenance <span class="text-red-400">*</span>
                    </label>
                    <input type="text"
                           name="lib_cmt_leu_sou_ths"
                           value="{{ old('lib_cmt_leu_sou_ths', $these->lib_cmt_leu_sou_ths) }}"
                           placeholder="ex: Salle de conférence A, Bâtiment principal..."
                           maxlength="200"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('lib_cmt_leu_sou_ths') border-red-300 @enderror">
                    @error('lib_cmt_leu_sou_ths')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Boutons --}}
        <div class="border-t border-gray-100 pt-5 flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Confirmer la composition du jury
            </button>
            <a href="{{ route('theses.show', $these->cd_ths) }}"
               class="text-[12px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>
