<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Mon dossier</span>
    </x-slot>

    @if(!$these)
        <div class="bg-white border border-gray-100 rounded-xl p-12 text-center">
            <p class="text-[16px] font-semibold text-gray-800 mb-2">Aucun dossier trouvé</p>
            <p class="text-[13px] text-gray-400">Votre dossier n'a pas encore été créé. Contactez le service de scolarité.</p>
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
                <span class="inline-flex items-center text-[12px] font-semibold px-3 py-1.5 rounded-full self-start
                    @if($these->eta_ths === 'valide') bg-green-50 text-green-700
                    @elseif($these->eta_ths === 'depose') bg-amber-50 text-amber-700
                    @elseif($these->eta_ths === 'cloture') bg-gray-100 text-gray-600
                    @else bg-blue-50 text-blue-700 @endif">
                    {{ ucfirst(str_replace('_', ' ', $these->eta_ths)) }}
                </span>
            </div>
            <div class="mt-6">
                <x-thesis-timeline :these="$these" />
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            {{-- ═══════════════════════════════════
                 DOCUMENTS
            ═══════════════════════════════════ --}}
            <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">

                <div class="px-5 py-4 border-b border-gray-50">
                    <p class="text-[13px] font-semibold text-gray-800">Mes documents</p>
                    <p class="text-[11px] text-gray-400">Pièces du dossier de soutenance</p>
                </div>

                @if(session('success'))
                    <div class="mx-5 mt-3 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[12px] text-green-700">
                        ✓ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mx-5 mt-3 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg text-[12px] text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @php
                    $annexes = [
                        'annexe1' => [
                            'label'  => "Demande d'autorisation de soutenance",
                            'upload' => true,
                            'info'   => 'Téléchargez le modèle, remplissez-le, signez-le et déposez-le en PDF.',
                        ],
                        'annexe2' => [
                            'label'  => 'Proposition de rapporteurs',
                            'upload' => false,
                            'info'   => 'Générée par le service doctoral après désignation des rapporteurs.',
                        ],
                        'annexe3' => [
                            'label'  => 'Composition du jury',
                            'upload' => false,
                            'info'   => 'Générée après validation de la composition du jury.',
                        ],
                        'annexe4' => [
                            'label'  => 'Procès-verbal de soutenance',
                            'upload' => false,
                            'info'   => 'Établi le jour de la soutenance.',
                        ],
                        'annexe5' => [
                            'label'  => 'Avis du jury',
                            'upload' => false,
                            'info'   => 'Délivré par le jury après délibération.',
                        ],
                        'annexe6' => [
                            'label'  => 'Attestation de corrections',
                            'upload' => false,
                            'info'   => 'Délivrée après validation des corrections éventuelles.',
                        ],
                    ];
                @endphp

                {{-- ── ANNEXE 1 — upload par le doctorant ── --}}
                @php
                    $doc1 = isset($these->documents) ? $these->documents->where('type_doc', 'annexe1')->first() : null;

                    if (!$doc1) {
                        $label1 = 'À déposer';
                        $badge1 = 'bg-amber-50 text-amber-700';
                    } elseif ($doc1->statut_doc === 'soumis') {
                        $label1 = 'Déposé — en attente';
                        $badge1 = 'bg-blue-50 text-blue-700';
                    } elseif ($doc1->statut_doc === 'valide') {
                        $label1 = 'Validé ✓';
                        $badge1 = 'bg-green-50 text-green-700';
                    } elseif ($doc1->statut_doc === 'rejete') {
                        $label1 = 'Rejeté';
                        $badge1 = 'bg-red-50 text-red-700';
                    } else {
                        $label1 = ucfirst($doc1->statut_doc);
                        $badge1 = 'bg-gray-100 text-gray-500';
                    }
                @endphp

                <div class="px-5 py-4 border-b border-gray-100 bg-blue-50/40">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div>
                            <p class="text-[12px] font-semibold text-gray-800">
                                Annexe 1 — Demande d'autorisation de soutenance
                            </p>
                            <p class="text-[11px] text-gray-500 mt-0.5">
                                Téléchargez le modèle, remplissez-le, signez-le et déposez-le en PDF.
                            </p>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-medium flex-shrink-0 {{ $badge1 }}">
                            {{ $label1 }}
                        </span>
                    </div>

                    @if($doc1 && $doc1->statut_doc === 'rejete' && $doc1->commentaire_doc)
                        <div class="mb-2 text-[11px] text-red-600 bg-red-50 px-3 py-2 rounded-lg">
                            Motif du rejet : {{ $doc1->commentaire_doc }}
                        </div>
                    @endif

                    <div class="flex items-center gap-3 mt-3 flex-wrap">
                        <a href="{{ asset('annexes/annexe1.pdf') }}" target="_blank"
                           class="text-[11px] font-semibold text-[#001429] border border-[#001429] px-3 py-1.5 rounded-lg hover:bg-[#001429] hover:text-white transition-colors">
                            ↓ Télécharger le modèle
                        </a>

                        <a href="{{ route('these.annexe1', $these->cd_ths) }}"
                           class="text-[11px] font-semibold text-white bg-[#001429] px-3 py-1.5 rounded-lg hover:bg-[#002244] transition-colors">
                            ↓ Annexe 1 pré-remplie
                        </a>

                        @if(!$doc1 || in_array($doc1->statut_doc ?? '', ['en_attente', 'rejete']))
                            @if(in_array($these->eta_ths, ['depose', 'valide']))
                                <form action="{{ route('dossier.upload', $these->cd_ths) }}"
                                      method="POST" enctype="multipart/form-data"
                                      class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="type_doc" value="annexe1">
                                    <label for="fichier_annexe1"
                                           class="cursor-pointer text-[11px] font-medium text-gray-600 border border-gray-200 px-3 py-1.5 rounded-lg hover:border-[#001429] hover:text-[#001429] transition-colors">
                                        <span id="fichier_label">Choisir un fichier PDF</span>
                                    </label>
                                    <input type="file" name="fichier" id="fichier_annexe1"
                                           accept=".pdf" class="hidden"
                                           onchange="document.getElementById('fichier_label').textContent = this.files[0]?.name || 'Choisir un fichier PDF'">
                                    <button type="submit"
                                            class="text-[11px] font-semibold text-white bg-[#001429] px-3 py-1.5 rounded-lg hover:bg-[#002244] transition-colors">
                                        Déposer
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- ── ANNEXES 2-6 — générées par l'administration ── --}}
                <div class="px-5 py-3 bg-gray-50/50 border-b border-gray-100">
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide">
                        Documents générés par l'administration
                    </p>
                </div>

                @foreach($annexes as $type => $annexe)
                    @if($type === 'annexe1') @continue @endif
                    @php
                        $num = substr($type, -1);
                        $doc = isset($these->documents)
                            ? $these->documents->where('type_doc', $type)->first()
                            : null;

                        if (!$doc) {
                            $labelDoc = 'En attente';
                            $badgeDoc = 'bg-gray-100 text-gray-400';
                        } elseif ($doc->statut_doc === 'valide') {
                            $labelDoc = 'Disponible ✓';
                            $badgeDoc = 'bg-green-50 text-green-700';
                        } elseif ($doc->statut_doc === 'soumis') {
                            $labelDoc = 'En cours';
                            $badgeDoc = 'bg-blue-50 text-blue-700';
                        } else {
                            $labelDoc = 'En attente';
                            $badgeDoc = 'bg-gray-100 text-gray-400';
                        }
                    @endphp

                    <div class="flex items-center justify-between px-5 py-3 border-t border-gray-50">
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded flex items-center justify-center flex-shrink-0 bg-gray-100">
                                <span class="text-[10px] font-bold text-gray-400">{{ $num }}</span>
                            </div>
                            <div>
                                <p class="text-[12px] font-medium text-gray-700">{{ $annexe['label'] }}</p>
                                <p class="text-[10px] text-gray-400">{{ $annexe['info'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            @if($doc && $doc->statut_doc === 'valide')
                                <a href="{{ route('dossier.download', $doc->cd_doc) }}"
                                   class="text-[10px] text-[#001429] border border-[#001429] px-2 py-1 rounded-lg hover:bg-[#001429] hover:text-white transition-colors">
                                    ↓ Télécharger
                                </a>
                            @endif
                            @if($type === 'annexe3' && in_array($these->eta_ths, ['soutenance_planifiee', 'soutenu', 'cloture']))
                                <a href="{{ route('these.annexe3', $these->cd_ths) }}"
                                   class="text-[10px] font-semibold text-white bg-[#001429] px-2 py-1 rounded-lg hover:bg-[#002244] transition-colors">
                                    ↓ Pré-remplie
                                </a>
                            @endif
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-medium {{ $badgeDoc }}">
                                {{ $labelDoc }}
                            </span>
                        </div>
                    </div>
                @endforeach

            </div>

            {{-- ═══════════════════════════════════
                 INFOS THÈSE
            ═══════════════════════════════════ --}}
            <div class="flex flex-col gap-4">
                <div class="bg-white border border-gray-100 rounded-xl p-5">
                    <p class="text-[13px] font-semibold text-gray-800 mb-4">Informations générales</p>
                    @foreach([
                        ['label' => 'Formation',       'val' => $these->formation->intitule_form ?? '—'],
                        ['label' => 'Laboratoire',     'val' => $these->structureRecherche->libelle_sr ?? '—'],
                        ['label' => 'Co-directeur',    'val' => $these->coDirecteur->lib_nom_per ?? 'Aucun'],
                        ['label' => 'Date soutenance', 'val' => isset($these->date_sou_ths) && $these->date_sou_ths
                            ? (is_string($these->date_sou_ths) ? $these->date_sou_ths : $these->date_sou_ths->format('d/m/Y'))
                            : 'Non planifiée'],
                        ['label' => 'Lieu',            'val' => $these->lib_cmt_leu_sou_ths ?? 'Non renseigné'],
                    ] as $info)
                        <div class="flex justify-between py-2 border-b border-gray-50 last:border-0">
                            <span class="text-[12px] text-gray-500">{{ $info['label'] }}</span>
                            <span class="text-[12px] font-medium text-gray-800">{{ $info['val'] }}</span>
                        </div>
                    @endforeach
                </div>

                @if(isset($these->date_sou_ths) && $these->date_sou_ths)
                    <div class="bg-[#001429] rounded-xl p-5 text-white">
                        <p class="text-[11px] text-white/50 mb-1">Soutenance planifiée le</p>
                        <p class="text-[22px] font-semibold">
                            {{ is_string($these->date_sou_ths) ? $these->date_sou_ths : $these->date_sou_ths->format('d/m/Y') }}
                        </p>
                        <p class="text-[12px] text-white/70 mt-1">{{ $these->lib_cmt_leu_sou_ths ?? '' }}</p>
                    </div>
                @endif
            </div>

        </div>

    @endif

</x-app-layout>