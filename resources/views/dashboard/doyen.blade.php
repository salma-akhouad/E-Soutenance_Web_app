<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="flex items-end justify-between mb-4">
        <div>
            <h1 class="text-[18px] font-semibold text-gray-900"
                style="font-family:'Source Serif 4',Georgia,serif">
                Tableau de bord
            </h1>
            <p class="text-[12px] text-gray-400 mt-0.5">Vue stratégique du département doctoral</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
        @foreach([
            ['label' => 'Total thèses',            'val' => $stats['total'],      'color' => '#001429'],
            ['label' => 'En attente désignation',  'val' => $stats['attente'],    'color' => '#B45309'],
            ['label' => 'Soutenances ce mois',     'val' => $stats['ce_mois'],    'color' => '#0C447C'],
            ['label' => 'Clôturées cette année',   'val' => $stats['annee'],      'color' => '#085041'],
        ] as $s)
            <div class="bg-white border border-gray-100 rounded-xl p-4">
                <div class="text-[26px] font-semibold leading-none" style="color:{{ $s['color'] }}">
                    {{ $s['val'] }}
                </div>
                <div class="text-[11px] text-gray-500 mt-1.5">{{ $s['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-3 mb-3">

        {{-- Donut --}}
        <div class="bg-white border border-gray-100 rounded-xl p-5">
            <p class="text-[12px] font-semibold text-gray-800 mb-4">Répartition par état</p>
            <div class="flex items-center gap-5">
                @php
                    $total = max($stats['total'], 1);
                    $c = 2 * M_PI * 40;
                    $segs = [
                        ['val' => $stats['depose'],  'color' => '#001429'],
                        ['val' => $stats['valide'],  'color' => '#1a4f8a'],
                        ['val' => $stats['soutenu'], 'color' => '#4a7aaa'],
                        ['val' => $stats['cloture'], 'color' => '#85b8e0'],
                    ];
                    $off = 0;
                @endphp
                <div class="relative flex-shrink-0" style="width:110px;height:110px">
                    <svg viewBox="0 0 110 110" class="w-full h-full">
                        <circle cx="55" cy="55" r="40" fill="none" stroke="#F1F5F9" stroke-width="15"/>
                        @foreach($segs as $s)
                            @if($s['val'] > 0)
                                @php $d = ($s['val']/$total)*$c; @endphp
                                <circle cx="55" cy="55" r="40" fill="none"
                                        stroke="{{ $s['color'] }}" stroke-width="15"
                                        stroke-dasharray="{{ $d }} {{ $c - $d }}"
                                        stroke-dashoffset="{{ -$off }}"
                                        transform="rotate(-90 55 55)"/>
                                @php $off += $d; @endphp
                            @endif
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-[18px] font-semibold text-[#001429]">{{ $stats['total'] }}</span>
                        <span class="text-[9px] text-gray-400">total</span>
                    </div>
                </div>
                <div class="flex flex-col gap-2 flex-1">
                    @foreach([
                        ['label' => 'Déposé',  'val' => $stats['depose'],  'color' => '#001429'],
                        ['label' => 'Validé',  'val' => $stats['valide'],  'color' => '#1a4f8a'],
                        ['label' => 'Soutenu', 'val' => $stats['soutenu'], 'color' => '#4a7aaa'],
                        ['label' => 'Clôturé', 'val' => $stats['cloture'], 'color' => '#85b8e0'],
                    ] as $s)
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-sm flex-shrink-0" style="background:{{ $s['color'] }}"></div>
                            <span class="text-[11px] text-gray-500 flex-1">{{ $s['label'] }}</span>
                            <span class="text-[12px] font-semibold text-gray-800">{{ $s['val'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Directeurs les plus actifs --}}
        <div class="bg-white border border-gray-100 rounded-xl p-5">
            <p class="text-[12px] font-semibold text-gray-800 mb-4">Directeurs les plus actifs</p>
            @php $max = $directeurs->max('nb') ?: 1; @endphp
            @forelse($directeurs as $dir)
                <div class="flex items-center gap-2 mb-3 last:mb-0">
                    <span class="text-[11px] text-gray-500 w-24 flex-shrink-0 truncate text-right">
                        {{ $dir->directeur->lib_nom_per ?? '—' }}
                    </span>
                    <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-[#001429] rounded-full"
                             style="width:{{ ($dir->nb / $max) * 100 }}%"></div>
                    </div>
                    <span class="text-[12px] font-semibold text-gray-800 w-4 text-right">
                        {{ $dir->nb }}
                    </span>
                </div>
            @empty
                <p class="text-[12px] text-gray-400 text-center py-4">Aucune donnée</p>
            @endforelse
        </div>

    </div>

    {{-- Thèses en attente --}}
    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-50">
            <p class="text-[13px] font-semibold text-gray-800">Thèses avec propositions du directeur — en attente de désignation</p>
        </div>
        <table class="w-full text-[13px]">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Code</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Sujet</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Directeur</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($theses as $these)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3">
                            <span class="font-mono text-[11px] bg-gray-100 px-2 py-0.5 rounded text-gray-600">
                                {{ $these->cd_ths }}
                            </span>
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-800">
                            {{ Str::limit($these->sjt_ths, 50) }}
                        </td>
                        <td class="px-5 py-3 text-gray-500">
                            {{ $these->directeur->lib_nom_per ?? '—' }}
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('demandes.create') }}?these={{ $these->cd_ths }}"
                               class="text-[11px] font-semibold text-[#001429] border border-[#001429] px-3 py-1 rounded-lg hover:bg-[#001429] hover:text-white transition-colors">
                                Désigner →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-gray-400">
                            Aucune thèse en attente.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>