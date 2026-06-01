<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Soumettre mon rapport</span>
    </x-slot>

    <div class="mb-5">
        <h1 class="text-[18px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Soumission du rapport d'expertise
        </h1>
        <p class="text-[12px] text-gray-400 mt-0.5">
            {{ $demande->these->cd_ths }} — {{ Str::limit($demande->these->sjt_ths, 60) }}
        </p>
    </div>

    {{-- Infos thèse --}}
    <div class="bg-white border border-gray-100 rounded-xl p-5 mb-4">
        <p class="text-[13px] font-semibold text-gray-800 mb-3">Informations de la thèse</p>
        @foreach([
            ['label' => 'Code',       'val' => $demande->these->cd_ths],
            ['label' => 'Sujet',      'val' => $demande->these->sjt_ths],
            ['label' => 'Directeur',  'val' => $demande->these->directeur->lib_nom_per ?? '—'],
            ['label' => 'Date limite','val' => $demande->date_lim_dmrap ? \Carbon\Carbon::parse($demande->date_lim_dmrap)->format('d/m/Y') : '—'],
        ] as $info)
            <div class="flex justify-between py-2 border-b border-gray-50 last:border-0">
                <span class="text-[12px] text-gray-500">{{ $info['label'] }}</span>
                <span class="text-[12px] font-medium text-gray-800">{{ $info['val'] }}</span>
            </div>
        @endforeach
    </div>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
            <p class="text-[13px] text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Formulaire soumission --}}
    <form action="{{ route('demandes.update', $demande->id_dem_rap) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="bg-white border border-gray-100 rounded-xl p-5 mb-4">
            <p class="text-[13px] font-semibold text-gray-800 mb-4">Mon rapport</p>

            {{-- Upload fichier --}}
            <div class="mb-5">
                <label class="text-[12px] text-gray-600 mb-2 block">
                    Fichier du rapport
                    <span class="text-red-500">*</span>
                </label>
                <input type="file" name="fichier_rapport" accept=".pdf,.doc,.docx"
                       class="text-[13px] text-gray-600 border border-gray-200 rounded-lg px-3 py-2 w-full focus:outline-none focus:border-[#001429]">
                <p class="text-[11px] text-gray-400 mt-1">Formats acceptés : PDF, Word (.doc, .docx)</p>
                @if($demande->fichier_rapport)
                    <p class="text-[11px] text-green-600 mt-1">✓ Rapport déjà soumis — vous pouvez en uploader un nouveau</p>
                @endif
            </div>

            {{-- Statut --}}
            <div class="mb-5">
                <p class="text-[12px] text-gray-600 mb-3">Avis sur la thèse :</p>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="statut" value="favorable"
                               class="accent-green-600 w-4 h-4"
                               {{ $demande->statut === 'favorable' ? 'checked' : '' }}>
                        <span class="text-[13px] font-medium text-green-700">Favorable</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="statut" value="defavorable"
                               class="accent-red-600 w-4 h-4"
                               {{ $demande->statut === 'defavorable' ? 'checked' : '' }}>
                        <span class="text-[13px] font-medium text-red-700">Défavorable</span>
                    </label>
                </div>
            </div>

            {{-- Commentaire --}}
            <div>
                <label class="text-[12px] text-gray-600 mb-2 block">
                    Commentaire / Observations
                    <span class="text-gray-400">(optionnel)</span>
                </label>
                <textarea name="commentaire" rows="5"
                          placeholder="Rédigez vos observations sur la thèse..."
                          class="w-full text-[13px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429] resize-none">{{ $demande->commentaire ?? '' }}</textarea>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-6 py-2.5 rounded-lg transition-colors">
                Soumettre mon rapport →
            </button>
            <a href="{{ route('demandes.index') }}"
               class="text-[13px] text-gray-500 border border-gray-200 px-6 py-2.5 rounded-lg hover:border-[#001429] transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>