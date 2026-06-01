<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('theses.index') }}" class="hover:text-[#001429] transition-colors">Thèses</a>
        &rsaquo; <span class="font-semibold text-[#001429]">{{ $these->cd_ths }}</span>
    </x-slot>

    <style>
        /* ── Police cohérente ── */
        * {
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .anim-1 {
            animation: fadeUp 0.35s ease both;
        }

        .anim-2 {
            animation: fadeUp 0.35s ease 0.07s both;
        }

        .anim-3 {
            animation: fadeUp 0.35s ease 0.14s both;
        }

        .anim-4 {
            animation: fadeUp 0.35s ease 0.21s both;
        }

        .anim-5 {
            animation: fadeUp 0.35s ease 0.28s both;
        }

        /* ── Cartes ── */
        .info-card {
            background: #fff;
            border: 1px solid #E8EDF3;
            border-radius: 14px;
            padding: 24px;
            transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
        }

        .info-card:hover {
            box-shadow: 0 6px 24px rgba(0, 20, 41, 0.07);
            border-color: #C7D7F0;
            transform: translateY(-2px);
        }

        /* ── Titre de carte ── */
        .card-title {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 13px;
            font-weight: 700;
            color: #324B6B;
            padding-left: 10px;
            border-left: 3px solid #265D97;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ── Labels ── */
        .info-label {
            font-size: 10px;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 13.5px;
            color: #1E293B;
            font-weight: 500;
        }

        .info-value.empty {
            color: #CBD5E1;
            font-style: italic;
            font-weight: 400;
        }

        .info-row {
            margin-bottom: 16px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        /* ── Boutons ── */
        .btn-action {
            display: inline-flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            white-space: nowrap;
            letter-spacing: 0.1px;
        }

        .btn-navy {
            background: #001429;
            color: #fff;
            border-color: #001429;
        }

        .btn-navy:hover {
            background: #002244;
            box-shadow: 0 4px 14px rgba(0, 20, 41, 0.25);
            transform: translateY(-1px);
        }

        .btn-green {
            background: #fff;
            color: #15803D;
            border-color: #86EFAC;
        }

        .btn-green:hover {
            background: #F0FDF4;
            box-shadow: 0 4px 14px rgba(21, 128, 61, 0.12);
            transform: translateY(-1px);
        }

        .btn-red {
            background: #fff;
            color: #B91C1C;
            border-color: #FECACA;
        }

        .btn-red:hover {
            background: #FFF5F5;
            box-shadow: 0 4px 14px rgba(185, 28, 28, 0.12);
            transform: translateY(-1px);
        }

        .btn-purple {
            background: #fff;
            color: #6D28D9;
            border-color: #DDD6FE;
        }

        .btn-purple:hover {
            background: #FAF5FF;
            box-shadow: 0 4px 14px rgba(109, 40, 217, 0.12);
            transform: translateY(-1px);
        }

        .btn-muted {
            background: #F8FAFC;
            color: #475569;
            border-color: #E2E8F0;
        }

        .btn-muted:hover {
            background: #F1F5F9;
            transform: translateY(-1px);
        }

        /* ── Barre actions ── */
        .actions-bar {
            background: #fff;
            border: 1px solid #E8EDF3;
            border-radius: 12px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ── Tables ── */
        .mini-table {
            width: 100%;
            border-collapse: collapse;
        }

        .mini-table th {
            text-align: left;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 700;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid #EEF2F7;
        }

        .mini-table td {
            padding: 10px;
            font-size: 13px;
            color: #1E293B;
            border-bottom: 0.5px solid #F1F5F9;
        }

        .mini-table tr:last-child td {
            border-bottom: none;
        }

        .mini-table tr:hover td {
            background: #FAFBFD;
        }

        /* ── État badge ── */
        .etat-badge {
            display: inline-flex;
            align-items: center;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid;
        }
    </style>

    {{-- Messages flash --}}
    @if (session('success'))
        <div
            class="mb-5 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[12px] text-green-700 anim-1">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if (session('warning'))
        <div
            class="mb-5 bg-white border border-amber-100 border-l-2 border-l-amber-500 px-4 py-3 rounded-lg text-[12px] text-amber-700">
            ⚠ {{ session('warning') }}
        </div>
    @endif
    @if (session('error'))
        <div
            class="mb-5 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg text-[12px] text-red-700 anim-1">
            {{ session('error') }}
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- EN-TÊTE — code + état flottants AU-DESSUS du titre       --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    @php
        $etatMap = [
            'depose' => ['bg' => '#FFFBEB', 'text' => '#92400E', 'border' => '#FCD34D', 'label' => 'Déposé'],
            'verifie' => ['bg' => '#EFF6FF', 'text' => '#1E40AF', 'border' => '#93C5FD', 'label' => 'Vérifié'],
            'valide' => ['bg' => '#F0FDF4', 'text' => '#15803D', 'border' => '#86EFAC', 'label' => 'Validé'],
            'rapporteurs_designes' => [
                'bg' => '#FAF5FF',
                'text' => '#6D28D9',
                'border' => '#C4B5FD',
                'label' => 'Rapporteurs désignés',
            ],
            'rapports_recus' => [
                'bg' => '#F0FDFA',
                'text' => '#0F766E',
                'border' => '#5EEAD4',
                'label' => 'Rapports reçus',
            ],
            'soutenance_planifiee' => [
                'bg' => '#F0F9FF',
                'text' => '#0369A1',
                'border' => '#7DD3FC',
                'label' => 'Soutenance planifiée',
            ],
            'soutenu' => ['bg' => '#F0FDF4', 'text' => '#15803D', 'border' => '#86EFAC', 'label' => 'Soutenu'],
            'cloture' => ['bg' => '#F8FAFC', 'text' => '#475569', 'border' => '#CBD5E1', 'label' => 'Clôturé'],
        ];
        $etat = $etatMap[$these->eta_ths] ?? [
            'bg' => '#F8FAFC',
            'text' => '#475569',
            'border' => '#CBD5E1',
            'label' => $these->eta_ths,
        ];
    @endphp

    <div class="flex items-start justify-between gap-6 mb-4 anim-1">

        {{-- Gauche : code + sujet --}}
        <div style="flex:1;min-width:0">

            {{-- Code thèse --}}
            <div style="margin-bottom:8px">
                <span
                    style="font-family:monospace; font-size:13px; font-weight:700;
             color:#324B6B;
             background:#F1F5F9;
             border:1.5px solid #88AFD5;
             padding:3px 10px; border-radius:5px; letter-spacing:0.5px">
                    {{ $these->cd_ths }}
                </span>
            </div>


            {{-- Titre du sujet --}}
            <h1
                style="font-family:'Source Serif 4',Georgia,serif;font-size:22px;font-weight:600;color:#001429;line-height:1.4;margin:0;max-width:700px">
                {{ $these->sjt_ths }}
            </h1>

        </div>

        {{-- Droite : état + dates --}}
        <div style="flex-shrink:0;text-align:right;padding-top:2px">

            {{-- État --}}
            <div style="margin-bottom:10px">
                <span
                    style="display:inline-block;font-size:11.5px;font-weight:700;
                 background:{{ $etat['bg'] }};
                 color:{{ $etat['text'] }};
                 border:1.5px solid {{ $etat['border'] }};
                 padding:4px 12px;
                 border-radius:7px;
                 letter-spacing:0.2px">
                    {{ $etat['label'] }}
                </span>
            </div>

            {{-- Dates --}}
            <div style="font-size:12px;color:#475569;line-height:1.8">
                <div>Soumis le <strong style="color:#334155">{{ $these->created_at?->format('d/m/Y') ?? '—' }}</strong>
                </div>
                <div>Modifié le <strong
                        style="color:#334155">{{ $these->updated_at?->format('d/m/Y à H:i') ?? '—' }}</strong></div>
            </div>

        </div>

    </div>


    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- BARRE D'ACTIONS                                           --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    <div class="actions-bar mb-5 anim-2" x-data>

        {{-- Éditer --}}
        @if (auth()->user()->isChargeGestion() ||
                (auth()->user()->isDirecteur() && $these->personnel_dir === auth()->user()->cd_per))
            <a href="{{ route('theses.edit', $these->cd_ths) }}" class="btn-action btn-navy">
                Éditer
            </a>
        @endif

        {{-- Valider --}}
        @if (auth()->user()->isChargeGestion() && $these->eta_ths === 'depose')
            <button class="btn-action btn-green"
                @click="$dispatch('open-modal', {
                        title: 'Valider ce dossier',
                        message: 'Confirmez-vous la validation du dossier {{ $these->cd_ths }} ? Le dossier passera à l\'état Validé.',
                        action: '{{ route('theses.valider', $these->cd_ths) }}',
                        method: 'PATCH'
                    })">
                Valider le dossier
            </button>
        @endif

        {{-- Proposer jury --}}
        @if (auth()->user()->isDirecteur() &&
                $these->personnel_dir === auth()->user()->cd_per &&
                $these->eta_ths === 'rapports_recus')
            <a href="{{ route('theses.jury', $these->cd_ths) }}" class="btn-action btn-purple">
                Proposer le jury
            </a>
        @endif

        @if(auth()->user()->isDirecteur() && $these->eta_ths === App\Models\These::ETAT_VALIDE && $these->personnel_dir === auth()->user()->cd_per)
    <a href="{{ route('theses.proposer-rapporteurs', $these->cd_ths) }}"
       class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-4 py-2 rounded-lg transition-colors">
        Proposer des rapporteurs →
    </a>
        @endif
        
        {{-- Clôturer --}}
        @if (auth()->user()->isChargeGestion() && $these->eta_ths === 'soutenu')
            <button class="btn-action btn-muted"
                @click="$dispatch('open-modal', {
                        title: 'Clôturer ce dossier',
                        message: 'Confirmez-vous la clôture définitive du dossier {{ $these->cd_ths }} ?',
                        action: '{{ route('theses.cloturer', $these->cd_ths) }}',
                        method: 'PATCH'
                    })">
                Clôturer
            </button>
        @endif
        {{-- Annexes pré-remplies --}}
@if(auth()->user()->isChargeGestion() || auth()->user()->isDirecteur())
    @if(in_array($these->eta_ths, ['valide', 'rapporteurs_designes', 'rapports_recus', 'soutenance_planifiee', 'soutenu', 'cloture']))
        <a href="{{ route('these.annexe1', $these->cd_ths) }}" class="btn-action btn-muted">
            ↓ Annexe 1
        </a>
    @endif
    @if(in_array($these->eta_ths, ['soutenance_planifiee', 'soutenu', 'cloture']))
        <a href="{{ route('these.annexe3', $these->cd_ths) }}" class="btn-action btn-muted">
            ↓ Annexe 3
        </a>
    @endif
@endif
        {{-- Supprimer --}}
        @if (auth()->user()->isChargeGestion() && $these->eta_ths === 'depose')
            <button class="btn-action btn-red"
                @click="$dispatch('open-modal', {
                        title: 'Supprimer ce dossier',
                        message: 'Confirmez-vous la suppression définitive du dossier {{ $these->cd_ths }} ? Cette action est irréversible.',
                        action: '{{ route('theses.destroy', $these->cd_ths) }}',
                        method: 'DELETE'
                    })">
                Supprimer
            </button>
        @endif

    </div>

    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- GRILLE DE CARTES                                          --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 gap-5">

        {{-- Informations générales --}}
        <div class="info-card anim-3">
            <div class="card-title">Informations générales</div>

            <div class="info-row">
                <div class="info-label">Formation doctorale</div>
                <div class="info-value {{ !$these->formation ? 'empty' : '' }}">
                    {{ $these->formation?->intitule_form ?? 'Non renseigné' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Structure de recherche</div>
                <div class="info-value {{ !$these->structureRecherche ? 'empty' : '' }}">
                    {{ $these->structureRecherche?->libelle_sr ?? 'Non renseigné' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Lieu de soutenance</div>
                <div class="info-value {{ !$these->lib_cmt_leu_sou_ths ? 'empty' : '' }}">
                    {{ $these->lib_cmt_leu_sou_ths ?? 'Non renseigné' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Date de soutenance prévue</div>
                <div class="info-value {{ !$these->date_sou_ths ? 'empty' : '' }}">
                    {{ $these->date_sou_ths?->format('d/m/Y') ?? 'Non planifiée' }}
                </div>
            </div>

            @if (auth()->user()->isChargeGestion())
                <div class="info-row">
                    <div class="info-label">Code Apogée</div>
                    <div class="info-value" style="font-family:monospace;font-size:12px;color:#475569">
                        {{ $these->cd_apoges ?? '—' }}
                    </div>
                </div>
            @endif
        </div>

        {{-- Encadrement --}}
        <div class="info-card anim-3">
            <div class="card-title">Encadrement</div>

            <div class="info-row">
                <div class="info-label">Directeur de thèse</div>
                <div class="info-value {{ !$these->directeur ? 'empty' : '' }}">
                    @if ($these->directeur)
                        <span
                            style="color:#94A3B8;font-size:11.5px;margin-right:5px">{{ $these->directeur->civilite_per }}</span>{{ $these->directeur->lib_nom_per }}
                        {{ $these->directeur->lib_pren_per }}
                    @else
                        Non renseigné
                    @endif
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Co-directeur</div>
                <div class="info-value {{ !$these->coDirecteur ? 'empty' : '' }}">
                    @if ($these->coDirecteur)
                        <span
                            style="color:#94A3B8;font-size:11.5px;margin-right:5px">{{ $these->coDirecteur->civilite_per }}</span>{{ $these->coDirecteur->lib_nom_per }}
                        {{ $these->coDirecteur->lib_pren_per }}
                    @else
                        Aucun co-directeur
                    @endif
                </div>
            </div>
        </div>

        {{-- Membres du jury --}}
        <div class="info-card anim-4">
            <div class="card-title">Membres du jury</div>

            @if ($these->jurys->count() > 0)
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Grade</th>
                            <th>Rôle</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($these->jurys as $jury)
                            <tr>
                                <td>
                                    <span
                                        style="color:#94A3B8;font-size:11px;margin-right:4px">{{ $jury->personnel?->civilite_per }}</span>{{ $jury->personnel?->lib_nom_per }}
                                    {{ $jury->personnel?->lib_pren_per }}
                                </td>
                                <td style="color:#94A3B8;font-size:12px">{{ $jury->grade_au_moment ?? '—' }}</td>
                                <td>
                                    <span
                                        style="font-size:11px;font-weight:600;background:#EFF6FF;color:#1E40AF;padding:2px 9px;border-radius:10px">
                                        {{ $jury->roleJury?->lib_roj ?? '—' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="padding:28px 0;text-align:center;color:#CBD5E1;font-size:13px;font-style:italic">
                    Aucun membre du jury désigné
                </div>
            @endif
        </div>

        {{-- Demandes rapporteur --}}
        <div class="info-card anim-4">
            <div class="card-title">Demandes rapporteur</div>

            @if ($these->demandesRapporteur->count() > 0)
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Rapporteur</th>
                            <th>Statut</th>
                            <th>Date limite</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($these->demandesRapporteur as $demande)
                            <tr>
                                <td>{{ $demande->rapporteur?->lib_nom_per ?? '—' }}
                                    {{ $demande->rapporteur?->lib_pren_per ?? '' }}</td>
                                <td>
                                    @php
                                        $statutMap = [
                                            'envoye' => ['bg' => '#EFF6FF', 'text' => '#1E40AF', 'label' => 'Envoyé'],
                                            'recu' => ['bg' => '#FFFBEB', 'text' => '#92400E', 'label' => 'Reçu'],
                                            'favorable' => [
                                                'bg' => '#F0FDF4',
                                                'text' => '#15803D',
                                                'label' => 'Favorable',
                                            ],
                                            'defavorable' => [
                                                'bg' => '#FFF5F5',
                                                'text' => '#B91C1C',
                                                'label' => 'Défavorable',
                                            ],
                                        ];
                                        $s = $statutMap[$demande->statut] ?? [
                                            'bg' => '#F1F5F9',
                                            'text' => '#64748B',
                                            'label' => $demande->statut ?? '—',
                                        ];
                                    @endphp
                                    <span
                                        style="font-size:11px;font-weight:600;background:{{ $s['bg'] }};color:{{ $s['text'] }};padding:2px 9px;border-radius:10px">
                                        {{ $s['label'] }}
                                    </span>
                                </td>
                                <td style="color:#94A3B8;font-size:12px">
                                    {{ $demande->date_lim_dmrap?->format('d/m/Y') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="padding:28px 0;text-align:center;color:#CBD5E1;font-size:13px;font-style:italic">
                    Aucune demande rapporteur envoyée
                </div>
            @endif
        </div>

    </div> 
    {{-- ══════════════════════════════════════════════════════════ --}}
{{-- SECTION DOCUMENTS — visible GEST uniquement               --}}
{{-- ══════════════════════════════════════════════════════════ --}}
@if(auth()->user()->isChargeGestion() && $these->documents->count() > 0)
<div class="info-card mt-5 anim-5">
    <div class="card-title">Documents déposés par le doctorant</div>

    @foreach($these->documents as $document)
    <div class="flex items-start justify-between gap-4 py-3 border-b border-gray-50 last:border-0">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                <span class="text-[10px] font-bold text-gray-500">PDF</span>
            </div>
            <div>
                @php
    $annexeLabels = [
        'annexe1' =>  'Demande d\'autorisation de soutenance',
        'annexe2' =>  'Proposition de rapporteurs',
        'annexe3' =>  'Composition du jury',
        'annexe4' => 'Procès-verbal de soutenance',
        'annexe5' => 'Avis du jury',
        'annexe6' => ' Attestation de corrections',
    ];
@endphp
<p class="text-[13px] font-medium text-gray-800">
    {{ $annexeLabels[$document->type_doc] ?? strtoupper($document->type_doc) }}
</p>
                <p class="text-[11px] text-gray-400">
                    Déposé le {{ $document->date_doc?->format('d/m/Y à H:i') ?? '—' }}
                </p>
                @if($document->commentaire_doc)
                    <p class="text-[11px] text-red-600 mt-1">
                        Motif : {{ $document->commentaire_doc }}
                    </p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
            {{-- Badge statut --}}
            @php
                $statutMap = [
                    'soumis'  => ['bg' => '#EFF6FF', 'text' => '#1E40AF', 'label' => 'En attente'],
                    'valide'  => ['bg' => '#F0FDF4', 'text' => '#15803D', 'label' => 'Validé ✓'],
                    'rejete'  => ['bg' => '#FFF5F5', 'text' => '#B91C1C', 'label' => 'Rejeté'],
                ];
                $s = $statutMap[$document->statut_doc] ?? ['bg' => '#F1F5F9', 'text' => '#64748B', 'label' => $document->statut_doc];
            @endphp
            <span style="font-size:11px;font-weight:600;background:{{ $s['bg'] }};color:{{ $s['text'] }};padding:3px 8px;border-radius:20px">
                {{ $s['label'] }}
            </span>

            {{-- Télécharger --}}
            <a href="{{ route('dossier.download', $document->cd_doc) }}"
               class="btn-action btn-muted" style="padding:4px 10px;font-size:11px">
                ↓
            </a>

            {{-- Valider / Rejeter --}}
            @if($document->statut_doc === 'soumis' && !in_array($these->eta_ths, ['soutenu', 'cloture']))
                <form action="{{ route('dossier.valider', $document->cd_doc) }}" method="POST" class="flex gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="statut_doc" value="valide">
                    <button type="submit" class="btn-action btn-green" style="padding:4px 10px;font-size:11px">
                        Valider
                    </button>
                </form>

                <form action="{{ route('dossier.valider', $document->cd_doc) }}" method="POST"
                      x-data="{ showComment: false, comment: '' }"
                      class="flex gap-2 items-center">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="statut_doc" value="rejete">
                    <div x-show="showComment" class="flex gap-2 items-center">
                        <input type="text" name="commentaire_doc" x-model="comment"
                               placeholder="Motif du rejet..."
                               class="text-[11px] border border-gray-200 rounded-lg px-2 py-1 focus:outline-none focus:border-red-300"
                               style="width:160px">
                        <button type="submit" class="btn-action btn-red" style="padding:4px 10px;font-size:11px">
                            Confirmer
                        </button>
                    </div>
                    <button type="button" x-show="!showComment" @click="showComment = true"
                            class="btn-action btn-red" style="padding:4px 10px;font-size:11px">
                        Rejeter
                    </button>
                </form>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

    {{-- Formulaire décision --}}
    @if (auth()->user()->isChargeGestion() && $these->eta_ths === 'soutenance_planifiee')
        <div id="decision" class="info-card mt-5 anim-5">
            <div class="card-title">Enregistrer la décision du jury</div>

            <form action="{{ route('theses.enregistrerDecision', $these->cd_ths) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-[12px] font-semibold text-gray-700 mb-2">Corrections requises ?</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 text-[13px] text-gray-700 cursor-pointer">
                            <input type="radio" name="corrections_requises" value="0" checked
                                class="accent-[#001429]"> Non
                        </label>
                        <label class="flex items-center gap-2 text-[13px] text-gray-700 cursor-pointer">
                            <input type="radio" name="corrections_requises" value="1" class="accent-[#001429]">
                            Oui
                        </label>
                    </div>
                </div>

                <div class="mb-5" id="suivi-field" style="display:none">
                    <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Personnel chargé du
                        suivi</label>
                    <select name="cd_per_suivi_corrections"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
                        <option value="">-- Sélectionner --</option>
                        @foreach ($these->jurys as $jury)
                            <option value="{{ $jury->cd_per }}">
                                {{ $jury->personnel?->lib_nom_per }} {{ $jury->personnel?->lib_pren_per }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-action btn-navy">Enregistrer la décision</button>
            </form>

            <script>
                document.querySelectorAll('input[name="corrections_requises"]').forEach(r => {
                    r.addEventListener('change', () => {
                        document.getElementById('suivi-field').style.display = r.value === '1' ? 'block' : 'none';
                    });
                });
            </script>
        </div>
    @endif

    {{-- Modal Alpine.js --}}
    <div x-data="{
        open: false,
        title: '',
        message: '',
        action: '',
        method: 'POST',
        openModal(title, message, action, method = 'POST') {
            this.title = title;
            this.message = message;
            this.action = action;
            this.method = method;
            this.open = true;
        },
        confirm() { this.$refs.confirmForm.submit(); }
    }"
        x-on:open-modal.window="openModal($event.detail.title,$event.detail.message,$event.detail.action,$event.detail.method)"
        x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" class="fixed inset-0 z-50 flex items-center justify-center"
        style="display:none">

        <div class="absolute inset-0 bg-[#001429]/20 backdrop-blur-sm" @click="open=false"></div>

        <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-7 max-w-sm w-full mx-4 z-10"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">

            <h3 style="font-family:'Source Serif 4',Georgia,serif;font-size:16px;font-weight:600;color:#001429;margin-bottom:8px"
                x-text="title"></h3>
            <p style="font-size:13px;color:#64748B;margin-bottom:24px;line-height:1.6" x-text="message"></p>

            <div class="flex gap-3 justify-end">
                <button @click="open=false" class="btn-action btn-muted">Annuler</button>
                <button @click="confirm()" class="btn-action btn-navy">Confirmer</button>
            </div>

            <form x-ref="confirmForm" :action="action" method="POST" style="display:none">
                @csrf
                <input type="hidden" name="_method" :value="method">
            </form>
        </div>
    </div>

</x-app-layout>
