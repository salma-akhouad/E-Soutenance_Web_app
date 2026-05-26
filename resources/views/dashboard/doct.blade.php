<x-app-layout>

    <x-slot name="header">
        @if (session('success'))
            <div
                class="mb-4 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[12px] text-green-700">
                ✓ {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div
                class="mb-4 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg text-[12px] text-red-700">
                {{ session('error') }}
            </div>
        @endif
        <span class="font-semibold text-[#001429]">Mon dossier</span>
    </x-slot>

    @if (!$these)
        <div class="bg-white border border-gray-100 rounded-xl p-12 text-center">
            <p class="text-[16px] font-semibold text-gray-800 mb-2">Aucun dossier trouvé</p>
            <p class="text-[13px] text-gray-400">Votre dossier n'a pas encore été créé. Contactez le service de
                scolarité.</p>
        </div>
    @else
        {{-- Header thèse --}}
        <div class="bg-white border border-gray-100 rounded-xl p-6 mb-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div>
                    <span class="font-mono text-[11px] text-gray-400">{{ $these->cd_ths }}</span>
                    <h1 class="text-[18px] font-semibold text-gray-900 mt-1"
                        style="font-family:'Source Serif 4',Georgia,serif">
                        {{ $these->sjt_ths }}
                    </h1>
                    <p class="text-[13px] text-gray-500 mt-1">
                        Directeur : {{ $these->directeur->lib_nom_per ?? '—' }}
                    </p>
                </div>
                <span
                    class="inline-flex items-center text-[12px] font-semibold px-3 py-1.5 rounded-full self-start
                    @if ($these->eta_ths === 'valide') bg-green-50 text-green-700
                    @elseif($these->eta_ths === 'depose') bg-amber-50 text-amber-700
                    @elseif($these->eta_ths === 'cloture') bg-gray-100 text-gray-600
                    @else bg-blue-50 text-blue-700 @endif">
                    {{ ucfirst(str_replace('_', ' ', $these->eta_ths)) }}
                </span>
            </div>

            {{-- Timeline --}}
            <div class="mt-6">
                <x-thesis-timeline :these="$these" />
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            {{-- Documents --}}
            <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-50">
                    <p class="text-[13px] font-semibold text-gray-800">Mes documents</p>
                    <p class="text-[11px] text-gray-400">Statut de chaque pièce du dossier</p>
                </div>
                @php
                    $annexes = [
                        'annexe1' => ['label' => 'Demande d\'autorisation de soutenance', 'upload' => true],
                        'annexe2' => ['label' => 'Proposition de rapporteurs', 'upload' => false],
                        'annexe3' => ['label' => 'Membres du jury', 'upload' => false],
                        'annexe4' => ['label' => 'PV de soutenance', 'upload' => false],
                        'annexe5' => ['label' => 'Avis du jury', 'upload' => false],
                        'annexe6' => ['label' => 'Attestation corrections', 'upload' => false],
                    ];
                @endphp
                @foreach ($annexes as $type => $annexe)
                    @php
                        $doc = isset($these->documents) ? $these->documents->where('type_doc', $type)->first() : null;
                    @endphp
                    <div class="flex items-center justify-between px-5 py-3 border-b border-gray-50 last:border-0">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0
                                @if (!$doc) bg-gray-100
                                @elseif($doc->statut_doc === 'valide') bg-green-50
                                @elseif($doc->statut_doc === 'rejete') bg-red-50
                                @else bg-amber-50 @endif">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="{{ !$doc ? '#9CA3AF' : ($doc->statut_doc === 'valide' ? '#059669' : ($doc->statut_doc === 'rejete' ? '#DC2626' : '#D97706')) }}"
                                    stroke-width="2" stroke-linecap="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[12px] font-medium text-gray-800">{{ $annexe['label'] }}</p>
                                @if ($doc && $doc->statut_doc === 'rejete' && $doc->commentaire_doc)
                                    <p class="text-[11px] text-red-500">{{ $doc->commentaire_doc }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            @if ($annexe['upload'] && (!$doc || in_array($doc->statut_doc ?? '', ['en_attente', 'rejete'])))
                                @if (in_array($these->eta_ths, ['depose', 'valide']))
                                    <form action="{{ route('dossier.upload', $these->cd_ths) }}" method="POST"
                                        enctype="multipart/form-data" class="flex items-center gap-1">
                                        @csrf
                                        <input type="hidden" name="type_doc" value="{{ $type }}">
                                        <input type="file" name="fichier" accept=".pdf"
                                            class="text-[10px] w-28 text-gray-500">
                                        <button type="submit"
                                            class="text-[10px] font-medium text-[#001429] border border-[#001429] px-2 py-1 rounded-lg">
                                            Envoyer
                                        </button>
                                    </form>
                                @endif
                            @endif
                            <span
                                class="text-[10px] px-2 py-0.5 rounded-full font-medium
                                @if (!$doc) bg-gray-100 text-gray-500
                                @elseif($doc->statut_doc === 'valide') bg-green-50 text-green-700
                                @elseif($doc->statut_doc === 'rejete') bg-red-50 text-red-700
                                @elseif($doc->statut_doc === 'soumis') bg-blue-50 text-blue-700
                                @else bg-amber-50 text-amber-700 @endif">
                                {{ !$doc ? 'Manquant' : ucfirst($doc->statut_doc) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Infos thèse --}}
            <div class="flex flex-col gap-4">
                <div class="bg-white border border-gray-100 rounded-xl p-5">
                    <p class="text-[13px] font-semibold text-gray-800 mb-4">Informations générales</p>
                    @foreach ([['label' => 'Formation', 'val' => $these->formation->intitule_form ?? '—'], ['label' => 'Laboratoire', 'val' => $these->structureRecherche->libelle_sr ?? '—'], ['label' => 'Co-directeur', 'val' => $these->coDirecteur->lib_nom_per ?? 'Aucun'], ['label' => 'Date soutenance', 'val' => isset($these->date_sou_ths) && $these->date_sou_ths ? (is_string($these->date_sou_ths) ? $these->date_sou_ths : $these->date_sou_ths->format('d/m/Y')) : 'Non planifiée'], ['label' => 'Lieu', 'val' => $these->lib_cmt_leu_sou_ths ?? 'Non renseigné']] as $info)
                        <div class="flex justify-between py-2 border-b border-gray-50 last:border-0">
                            <span class="text-[12px] text-gray-500">{{ $info['label'] }}</span>
                            <span class="text-[12px] font-medium text-gray-800">{{ $info['val'] }}</span>
                        </div>
                    @endforeach
                </div>

                @if (isset($these->date_sou_ths) && $these->date_sou_ths)
                    <div class="bg-[#001429] rounded-xl p-5 text-white">
                        <p class="text-[11px] text-white/50 mb-1">Soutenance planifiée le</p>
                        <p class="text-[22px] font-semibold">
                            {{ is_string($these->date_sou_ths) ? $these->date_sou_ths : $these->date_sou_ths->format('d/m/Y') }}
                        </p>
                        <p class="text-[12px] text-white/70 mt-1">
                            {{ $these->lib_cmt_leu_sou_ths ?? '' }}
                        </p>
                    </div>
                @endif
            </div>

        </div>

    @endif

</x-app-layout>
