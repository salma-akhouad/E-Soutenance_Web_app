<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="mb-5">
        <h1 class="text-[18px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Mes demandes de rapport
        </h1>
        <p class="text-[12px] text-gray-400 mt-0.5">
            {{ $demandes->count() }} demande(s) assignée(s)
        </p>
    </div>

    {{-- Ligne 1 : stats + cartes sur la même ligne --}}
    <div class="grid grid-cols-12 gap-3 mb-4">

        {{-- Compteurs verticaux à gauche --}}
        <div class="col-span-3 flex flex-col gap-3">
            @foreach([
                ['label' => 'Total',      'val' => $demandes->count(),                                          'color' => 'text-[#001429]'],
                ['label' => 'En attente', 'val' => $demandes->where('statut', 'envoye')->count(),               'color' => 'text-amber-800'],
                ['label' => 'Soumis',     'val' => $demandes->whereIn('statut', ['favorable','defavorable'])->count(), 'color' => 'text-green-700'],
            ] as $s)
                <div class="bg-white border border-gray-100 rounded-xl p-4 flex-1">
                    <div class="text-[26px] font-semibold {{ $s['color'] }}">{{ $s['val'] }}</div>
                    <div class="text-[11px] text-gray-500 mt-1">{{ $s['label'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Cartes circulaires à droite --}}
        <div class="col-span-9 grid grid-cols-2 gap-3">
            @forelse($demandes as $demande)
                @php
                    $estSoumis = in_array($demande->statut, ['favorable', 'defavorable']);
                    $pct = $estSoumis ? 100 : 50;
                    $circumference = 2 * M_PI * 20;
                    $dash = ($pct / 100) * $circumference;
                    $strokeColor = match($demande->statut) {
                        'favorable'   => '#059669',
                        'defavorable' => '#DC2626',
                        default       => '#D97706',
                    };
                    $badgeBg = match($demande->statut) {
                        'favorable'   => 'bg-green-50 text-green-800',
                        'defavorable' => 'bg-red-50 text-red-800',
                        default       => 'bg-amber-50 text-amber-800',
                    };
                    $badgeLabel = match($demande->statut) {
                        'favorable'   => 'Favorable',
                        'defavorable' => 'Défavorable',
                        default       => 'En attente',
                    };
                    $joursRestants = 12;
                @endphp

                <div class="bg-white border border-gray-100 rounded-xl p-5 flex flex-col justify-between">
                    <div class="flex items-start gap-4 mb-4">
                        <div class="relative flex-shrink-0" style="width:52px;height:52px">
                            <svg viewBox="0 0 52 52" class="w-full h-full">
                                <circle cx="26" cy="26" r="20" fill="none" stroke="#F1F5F9" stroke-width="5"/>
                                <circle cx="26" cy="26" r="20" fill="none"
                                        stroke="{{ $strokeColor }}" stroke-width="5"
                                        stroke-dasharray="{{ $dash }} {{ $circumference - $dash }}"
                                        stroke-dashoffset="{{ $circumference / 4 }}"
                                        transform="rotate(-90 26 26)"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-[10px] font-semibold text-gray-700">{{ $pct }}%</span>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-[10px] text-gray-400">{{ $demande->cd_ths }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full {{ $badgeBg }}">{{ $badgeLabel }}</span>
                            </div>
                            <p class="text-[13px] font-semibold text-gray-800 mt-1 truncate">
                                {{ Str::limit($demande->these->sjt_ths ?? '—', 40) }}
                            </p>
                        </div>
                    </div>

                    @if(!$estSoumis)
                        <div>
                            <div class="flex items-center justify-between bg-amber-50 rounded-lg px-3 py-2 mb-2">
                                <div>
                                    <p class="text-[10px] text-amber-700">Délai restant</p>
                                    <p class="text-[13px] font-semibold text-amber-800">{{ $joursRestants }} jours</p>
                                </div>
                                <span>⏱</span>
                            </div>
                            <div class="h-1 bg-gray-100 rounded-full mb-3">
                                <div class="h-full bg-amber-500 rounded-full"
                                     style="width:{{ max(5, (30 - $joursRestants) / 30 * 100) }}%"></div>
                            </div>
                            <a href="{{ route('demandes.edit',  $demande->id_dem_rap) }}"
                               class="block text-center text-[12px] font-semibold text-white bg-[#001429] px-4 py-2 rounded-lg hover:bg-[#002244] transition-colors">
                                Soumettre rapport →
                            </a>
                        </div>
                    @else
                        <div>
                            <div class="flex items-center justify-between bg-green-50 rounded-lg px-3 py-2 mb-2">
                                <div>
                                    <p class="text-[10px] text-green-700">Rapport soumis</p>
                                    <p class="text-[12px] font-semibold text-green-800">Traitement terminé</p>
                                </div>
                                <span>✓</span>
                            </div>
                            <div class="h-1 bg-green-100 rounded-full">
                                <div class="h-full bg-green-500 rounded-full w-full"></div>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-2 bg-white border border-gray-100 rounded-xl p-12 text-center">
                    <p class="text-[14px] font-medium text-gray-800">Aucune demande assignée</p>
                    <p class="text-[12px] text-gray-400 mt-1">Vous serez notifié quand un rapport vous sera demandé.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Historique — layout horizontal sans vide --}}
    <div class="bg-white border border-gray-100 rounded-xl p-5">
        <p class="text-[13px] font-semibold text-gray-800 mb-4">Mon historique en tant que rapporteur</p>

        <div class="grid grid-cols-12 gap-5">

            {{-- Chiffres --}}
            <div class="col-span-4 grid grid-cols-3 gap-3">
                @foreach([
                    ['label' => 'Rédigés',     'val' => $historique['total'],        'color' => 'text-[#001429]'],
                    ['label' => 'Favorables',  'val' => $historique['favorables'],   'color' => 'text-green-700'],
                    ['label' => 'Défavorables','val' => $historique['defavorables'], 'color' => 'text-red-700'],
                ] as $h)
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <div class="text-[22px] font-semibold {{ $h['color'] }}">{{ $h['val'] }}</div>
                        <div class="text-[10px] text-gray-500 mt-1">{{ $h['label'] }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Séparateur --}}
            <div class="col-span-1 flex items-center justify-center">
                <div class="h-full w-px bg-gray-100"></div>
            </div>

            {{-- Spécialités --}}
            <div class="col-span-7">
                <p class="text-[11px] font-semibold text-gray-600 mb-3">Mes spécialités</p>
                @php $maxSpec = max(1, collect($historique['specialites'])->max('nb')); @endphp
                @foreach($historique['specialites'] as $spec)
                    <div class="flex items-center gap-3 mb-2 last:mb-0">
                        <span class="text-[11px] text-gray-500 flex-shrink-0" style="width:110px">
                            {{ $spec['label'] }}
                        </span>
                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#001429] rounded-full"
                                 style="width:{{ ($spec['nb'] / $maxSpec) * 100 }}%"></div>
                        </div>
                        <span class="text-[12px] font-semibold text-gray-800 w-4 text-right">{{ $spec['nb'] }}</span>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

</x-app-layout>
