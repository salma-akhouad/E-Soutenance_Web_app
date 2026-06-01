<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Thèses</span>
    </x-slot>

    <div class="flex items-start justify-between mb-5">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
                Dossiers de thèse
            </h1>
            <p class="text-[12px] text-gray-400 mt-1">
                @if (auth()->user()->isDoyen())
                    Thèses validées en attente de désignation des rapporteurs
                @else
                    Liste des thèses enregistrées dans le système
                @endif
            </p>
        </div>

        @if (auth()->user()->isChargeGestion())
            <a href="{{ route('theses.create') }}"
                class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-4 py-2 rounded-lg transition-colors">
                + Nouvelle thèse
            </a>
        @endif
    </div>

    @if (session('success'))
        <div
            class="mb-5 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[12px] text-green-700">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div
            class="mb-5 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg text-[12px] text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if (session('info'))
        <div
            class="mb-5 bg-white border border-blue-100 border-l-2 border-l-blue-400 px-4 py-3 rounded-lg text-[12px] text-blue-700">
            {{ session('info') }}
        </div>
    @endif
     @if(auth()->user()->isChargeGestion())
<form method="GET" action="{{ route('theses.index') }}" class="bg-white border border-gray-100 rounded-xl p-4 mb-4">
    <div class="grid grid-cols-6 gap-3">

        {{-- Recherche --}}
        <div class="col-span-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher par sujet, code, Apogée..."
                   class="w-full text-[12px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]">
        </div>

        {{-- État --}}
        <select name="eta_ths" class="text-[12px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]">
            <option value="">Tous les états</option>
            <option value="depose" {{ request('eta_ths') == 'depose' ? 'selected' : '' }}>Déposé</option>
            <option value="valide" {{ request('eta_ths') == 'valide' ? 'selected' : '' }}>Validé</option>
            <option value="rapporteurs_designes" {{ request('eta_ths') == 'rapporteurs_designes' ? 'selected' : '' }}>Rapp. désignés</option>
            <option value="rapports_recus" {{ request('eta_ths') == 'rapports_recus' ? 'selected' : '' }}>Rapports reçus</option>
            <option value="soutenance_planifiee" {{ request('eta_ths') == 'soutenance_planifiee' ? 'selected' : '' }}>Soutenance planifiée</option>
            <option value="soutenu" {{ request('eta_ths') == 'soutenu' ? 'selected' : '' }}>Soutenu</option>
            <option value="cloture" {{ request('eta_ths') == 'cloture' ? 'selected' : '' }}>Clôturé</option>
        </select>

        {{-- Formation --}}
        <select name="cd_form" class="text-[12px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]">
            <option value="">Toutes les formations</option>
            @foreach($formations as $formation)
                <option value="{{ $formation->cd_form }}" {{ request('cd_form') == $formation->cd_form ? 'selected' : '' }}>
                    {{ $formation->intitule_form }}
                </option>
            @endforeach
        </select>

        {{-- Directeur --}}
        <select name="personnel_dir" class="text-[12px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]">
            <option value="">Tous les directeurs</option>
            @foreach($directeurs as $dir)
                <option value="{{ $dir->cd_per }}" {{ request('personnel_dir') == $dir->cd_per ? 'selected' : '' }}>
                    {{ $dir->lib_nom_per }} {{ $dir->lib_pren_per }}
                </option>
            @endforeach
        </select>
        {{-- Année --}}
<input type="number" name="annee" value="{{ request('annee') }}"
       placeholder="Année ex: 2023"
       min="2000" max="{{ date('Y') }}"
       class="text-[12px] border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]">

    </div>

    <div class="flex gap-2 mt-3">
        <button type="submit"
                class="text-[12px] font-semibold text-white bg-[#001429] px-4 py-2 rounded-lg hover:bg-[#002244] transition-colors">
            Filtrer
        </button>
       @if(request()->hasAny(['search', 'eta_ths', 'cd_form', 'cd_sr', 'personnel_dir', 'annee']))
            <a href="{{ route('theses.index') }}"
               class="text-[12px] text-gray-500 border border-gray-200 px-4 py-2 rounded-lg hover:border-[#001429] transition-colors">
                Réinitialiser
            </a>
        @endif
        <span class="text-[11px] text-gray-400 self-center ml-2">
            {{ $theses->total() }} résultat(s)
        </span>
    </div>
</form>
@endif
    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
        <div style="overflow-x:auto">
            <table id="theses-table" style="width:100%;table-layout:fixed;border-collapse:collapse">
                <colgroup>
                    <col style="width:120px">
                    <col style="width:220px">
                    <col style="width:130px">
                    <col style="width:150px">
                    <col style="width:105px">
                    <col style="width:90px">
                    <col style="width:90px">
                    <col style="width:160px">
                </colgroup>
                <thead>
                    <tr style="background:#FAFBFC;border-bottom:1px solid #EEF2F7">
                        <th class="th-cell">Code</th>
                        <th class="th-cell">Sujet<div class="col-handle"></div>
                        </th>
                        <th class="th-cell">Directeur<div class="col-handle"></div>
                        </th>
                        <th class="th-cell">Formation<div class="col-handle"></div>
                        </th>
                        <th class="th-cell">État<div class="col-handle"></div>
                        </th>
                        <th class="th-cell">Soumis le<div class="col-handle"></div>
                        </th>
                        <th class="th-cell">Apogée<div class="col-handle"></div>
                        </th>
                        @if (!auth()->user()->isDoyen())
                            <th class="th-cell" style="text-align:right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($theses as $these)
                        <tr class="tr-row">

                            {{-- Code thèse --}}
                            <td class="td-cell" style="overflow:visible;white-space:nowrap">
                                <span
                                    style="font-family:monospace;font-size:10.5px;font-weight:700;color:#001429;background:#EFF6FF;padding:2px 7px;border-radius:4px">
                                    {{ $these->cd_ths }}
                                </span>
                            </td>

                            {{-- Sujet tronqué --}}
                            <td class="td-cell" style="font-size:13px;font-weight:500;color:#1E293B">
                                {{ Str::limit($these->sjt_ths, 40) }}
                            </td>

                            {{-- Directeur --}}
                            <td class="td-cell" style="font-size:12px;color:#374151">
                                {{ $these->directeur?->lib_nom_per ?? '—' }}
                                {{ $these->directeur?->lib_pren_per ?? '' }}
                            </td>

                            {{-- Formation --}}
                            <td class="td-cell" style="font-size:12px;color:#374151">
                                {{ Str::limit($these->formation?->intitule_form ?? '—', 25) }}
                            </td>

                            {{-- État avec couleur --}}
                            <td class="td-cell">
                                @php
                                    $etatColors = [
                                        'depose' => ['bg' => '#FEF9C3', 'text' => '#854D0E', 'label' => 'Déposé'],
                                        'verifie' => ['bg' => '#DBEAFE', 'text' => '#1E40AF', 'label' => 'Vérifié'],
                                        'valide' => ['bg' => '#DCFCE7', 'text' => '#166534', 'label' => 'Validé'],
                                        'rapporteurs_designes' => [
                                            'bg' => '#EDE9FE',
                                            'text' => '#5B21B6',
                                            'label' => 'Rapp. désignés',
                                        ],
                                        'rapports_recus' => [
                                            'bg' => '#CCFBF1',
                                            'text' => '#0F766E',
                                            'label' => 'Rapports reçus',
                                        ],
                                        'soutenance_planifiee' => [
                                            'bg' => '#E0F2FE',
                                            'text' => '#0369A1',
                                            'label' => 'Soutenance planif.',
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
                                <span
                                    style="font-size:11px;font-weight:600;background:{{ $etat['bg'] }};color:{{ $etat['text'] }};padding:3px 8px;border-radius:20px;white-space:nowrap">
                                    {{ $etat['label'] }}
                                </span>
                            </td>

                            {{-- Date de soumission --}}
                            <td class="td-cell" style="font-size:12px;color:#94A3B8">
                                {{ $these->created_at?->format('d/m/Y') ?? '—' }}
                            </td>

                            {{-- Code Apogée --}}
                            <td class="td-cell" style="font-size:11px;color:#94A3B8;font-family:monospace">
                                {{ Str::limit($these->cd_apoges ?? '—', 10) }}
                            </td>

                            {{-- Actions --}}
                            @if (!auth()->user()->isDoyen())
                                <td class="td-cell" style="text-align:right">
                                    <div style="display:flex;gap:5px;justify-content:flex-end;align-items:center">

                                        {{-- Voir — tout le monde sauf DOYEN --}}
                                        @if (!auth()->user()->isDoyen())
                                            <a href="{{ route('theses.show', $these->cd_ths) }}"
                                                style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none;white-space:nowrap">
                                                Voir
                                            </a>
                                        @endif

                                        {{-- Éditer — GEST ou directeur principal --}}
                                        @if (auth()->user()->isChargeGestion() ||
                                                (auth()->user()->isDirecteur() && $these->personnel_dir === auth()->user()->cd_per))
                                            <a href="{{ route('theses.edit', $these->cd_ths) }}"
                                                style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none;white-space:nowrap">
                                                Éditer
                                            </a>
                                        @endif

                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isDoyen() ? 7 : 8 }}" style="padding:48px;text-align:center;color:#94A3B8;font-size:13px">
                                Aucune thèse trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($theses->hasPages())
            <div style="padding:12px 16px;border-top:0.5px solid #EEF2F7;background:#FAFBFC">
                {{ $theses->links() }}
            </div>
        @endif
    </div>

    <style>
        #theses-table {
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .th-cell {
            position: relative;
            padding: 9px 14px;
            text-align: left;
            font-size: 10.5px;
            font-weight: 700;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            white-space: nowrap;
            border-right: 1px solid #EEF2F7;
            user-select: none;
            background: #FAFBFC;
        }

        .th-cell:last-child {
            border-right: none;
        }

        .td-cell {
            padding: 10px 14px;
            border-right: 1px solid #F1F5F9;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            vertical-align: middle;
        }

        .td-cell:last-child {
            border-right: none;
        }

        .tr-row {
            border-bottom: 0.5px solid #F1F5F9;
            transition: background 0.1s;
        }

        .tr-row:last-child {
            border-bottom: none;
        }

        .tr-row:hover {
            background: #FAFBFD;
        }

        .col-handle {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            cursor: col-resize;
        }

        .col-handle:hover,
        .col-handle.active {
            background: rgba(0, 20, 41, 0.15);
        }
    </style>

    <script>
        (function() {
            const table = document.getElementById('theses-table');
            if (!table) return;
            const cols = table.querySelectorAll('colgroup col');
            let dragging = false,
                colIndex, startX, startW;

            table.querySelectorAll('.col-handle').forEach(handle => {
                handle.addEventListener('mousedown', e => {
                    e.preventDefault();
                    const th = handle.closest('th');
                    const ths = Array.from(table.querySelectorAll('thead th'));
                    colIndex = ths.indexOf(th);
                    startX = e.clientX;
                    startW = parseInt(cols[colIndex].style.width);
                    dragging = true;
                    handle.classList.add('active');
                    document.body.style.cursor = 'col-resize';
                    document.body.style.userSelect = 'none';
                });
            });

            document.addEventListener('mousemove', e => {
                if (!dragging) return;
                const newW = Math.max(60, startW + (e.clientX - startX));
                cols[colIndex].style.width = newW + 'px';
            });

            document.addEventListener('mouseup', () => {
                if (!dragging) return;
                dragging = false;
                document.body.style.cursor = '';
                document.body.style.userSelect = '';
                table.querySelectorAll('.col-handle').forEach(h => h.classList.remove('active'));
            });
        })();
    </script>

</x-app-layout>
