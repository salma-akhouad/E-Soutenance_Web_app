<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    {{-- Top bar --}}
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-[18px] font-semibold text-gray-900"
                style="font-family:'Source Serif 4',Georgia,serif">
                Tableau de bord
            </h1>
            <p class="text-[12px] text-gray-400 mt-0.5">E-Soutenance — Vue d'ensemble</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('theses.create') }}"
               class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-4 py-1.5 rounded-lg transition-colors">
                + Nouvelle thèse
            </a>
            <a href="{{ route('register') }}"
               class="text-[12px] text-gray-600 border border-gray-200 hover:border-[#001429] px-4 py-1.5 rounded-lg transition-colors">
                + Compte
            </a>
           <a href="{{ route('statistiques.index') }}"
               class="text-[12px] text-gray-600 border border-gray-200 hover:border-[#001429] px-4 py-1.5 rounded-lg transition-colors">
                Statistiques →
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-3 mb-4">
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[28px] font-semibold text-[#001429]">{{ $stats['total'] }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Total thèses</div>
            <div class="text-[10px] text-green-600 mt-1.5">↑ +3 ce mois</div>
        </div>
        <div class="bg-[#001429] rounded-xl p-4">
            <div class="text-[28px] font-semibold text-white">{{ $stats['depose'] }}</div>
            <div class="text-[11px] text-white/50 mt-1">En attente validation</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[28px] font-semibold text-[#001429]">{{ $stats['utilisateurs'] }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Utilisateurs actifs</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[28px] font-semibold {{ $bloques->count() > 0 ? 'text-amber-700' : 'text-[#001429]' }}">
                {{ $bloques->count() }}
            </div>
            <div class="text-[11px] text-gray-500 mt-1">Dossiers bloqués</div>
            @if($bloques->count() > 0)
                <div class="text-[10px] text-amber-600 mt-1.5">⚠ Depuis 7j+</div>
            @endif
        </div>
    </div>

    {{-- Layout principal --}}
    <div class="grid grid-cols-3 gap-3 mb-3">

        {{-- Graphe évolution --}}
        <div class="col-span-2 bg-white border border-gray-100 rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-[13px] font-semibold text-gray-800">Évolution des dossiers</p>
                    <p class="text-[11px] text-gray-400">6 derniers mois</p>
                </div>
                <div class="flex gap-3">
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-0.5 bg-[#001429] rounded"></div>
                        <span class="text-[10px] text-gray-500">Déposées</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-0.5 bg-[#4a7aaa] rounded" style="border-top: 2px dashed #4a7aaa;height:0"></div>
                        <span class="text-[10px] text-gray-500">Validées</span>
                    </div>
                </div>
            </div>
            <div style="position:relative;height:160px">
                <canvas id="mainChart" role="img"
                        aria-label="Courbe évolution mensuelle des thèses déposées et validées sur 6 mois">
                    Données mensuelles : déposées et validées.
                </canvas>
            </div>
        </div>

        {{-- Droite : donut + bloqués --}}
        <div class="flex flex-col gap-3">

            {{-- Donut compact --}}
            <div class="bg-white border border-gray-100 rounded-xl p-4">
                <p class="text-[12px] font-semibold text-gray-800 mb-3">Répartition actuelle</p>
                <div class="flex items-center gap-3">
                    <div style="position:relative;width:70px;height:70px;flex-shrink:0">
                        <canvas id="donutChart" role="img"
                                aria-label="Donut répartition thèses par état">
                            Répartition : Déposé 6, Validé 9, Soutenu 5, Clôturé 4.
                        </canvas>
                    </div>
                    <div class="flex flex-col gap-1.5 flex-1">
                        @foreach([
                            ['label' => 'Déposé',  'val' => $stats['depose'],  'color' => '#001429'],
                            ['label' => 'Validé',  'val' => $stats['valide'],  'color' => '#1a4f8a'],
                            ['label' => 'Soutenu', 'val' => $stats['soutenu'], 'color' => '#4a7aaa'],
                            ['label' => 'Clôturé', 'val' => $stats['cloture'], 'color' => '#85b8e0'],
                        ] as $s)
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-sm flex-shrink-0"
                                     style="background:{{ $s['color'] }}"></div>
                                <span class="text-[10px] text-gray-500 flex-1">{{ $s['label'] }}</span>
                                <span class="text-[11px] font-semibold text-gray-800">{{ $s['val'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Bloqués --}}
            <div class="bg-white border border-gray-100 rounded-xl p-4 flex-1">
                <p class="text-[12px] font-semibold text-gray-800 mb-3">Dossiers bloqués</p>
                @forelse($bloques->take(3) as $these)
                    <div class="flex items-center gap-2 py-1.5 border-b border-gray-50 last:border-0">
                        <div class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[11px] font-medium text-gray-800 truncate">
                                {{ Str::limit($these->sjt_ths, 25) }}
                            </p>
                            <p class="text-[10px] font-mono text-gray-400">{{ $these->cd_ths }}</p>
                        </div>
                        <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-amber-50 text-amber-700 flex-shrink-0">
                            {{ $these->eta_ths }}
                        </span>
                    </div>
                @empty
                    <p class="text-[12px] text-gray-400 text-center py-3">Aucun dossier bloqué</p>
                @endforelse
            </div>

        </div>
    </div>

    {{-- Activité récente --}}
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <div class="flex items-center justify-between mb-3">
            <p class="text-[13px] font-semibold text-gray-800">Activité récente</p>
            <a href="{{ route('theses.index') }}"
               class="text-[10px] text-gray-500 hover:text-[#001429] border border-gray-200 px-2.5 py-1 rounded-lg transition-colors">
                Voir tout →
            </a>
        </div>
        <div class="grid grid-cols-3 gap-3">
            @foreach($recentes as $these)
                <a href="{{ route('theses.show', $these->cd_ths) }}"
                   class="flex items-center gap-3 p-2.5 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                    <div class="w-8 h-8 rounded-lg bg-[#001429] flex items-center justify-center flex-shrink-0">
                        <span class="text-[9px] font-bold text-white">
                            {{ substr($these->cd_ths, -3) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[11px] font-semibold text-gray-800 truncate">
                            {{ Str::limit($these->sjt_ths, 28) }}
                        </p>
                        <p class="text-[10px] text-gray-400 truncate">
                            {{ $these->directeur->lib_nom_per ?? '—' }}
                        </p>
                    </div>
                    <span class="text-[9px] px-1.5 py-0.5 rounded-full flex-shrink-0
                        @if($these->eta_ths === 'valide') bg-green-50 text-green-700
                        @elseif($these->eta_ths === 'depose') bg-amber-50 text-amber-700
                        @else bg-gray-100 text-gray-600
                        @endif">
                        {{ $these->eta_ths }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
    <script>
        const isDark = matchMedia('(prefers-color-scheme: dark)').matches;
        const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
        const textColor = isDark ? 'rgba(255,255,255,0.4)' : 'rgba(0,0,0,0.35)';

        new Chart(document.getElementById('mainChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [
                    {
                        label: 'Déposées',
                        data: [3, 5, 4, 6, 5, 6],
                        borderColor: '#001429',
                        backgroundColor: 'rgba(0,20,41,0.05)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#001429',
                    },
                    {
                        label: 'Validées',
                        data: [2, 3, 4, 5, 7, 9],
                        borderColor: '#4a7aaa',
                        backgroundColor: 'rgba(74,122,170,0.05)',
                        borderWidth: 2,
                        borderDash: [4, 2],
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#4a7aaa',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { size: 10 } },
                        border: { display: false },
                    },
                    y: {
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { size: 10 }, stepSize: 2 },
                        border: { display: false },
                        beginAtZero: true,
                    }
                }
            }
        });

        new Chart(document.getElementById('donutChart'), {
            type: 'doughnut',
            data: {
                labels: ['Déposé', 'Validé', 'Soutenu', 'Clôturé'],
                datasets: [{
                    data: [
                        {{ $stats['depose'] }},
                        {{ $stats['valide'] }},
                        {{ $stats['soutenu'] }},
                        {{ $stats['cloture'] }},
                    ],
                    backgroundColor: ['#001429', '#1a4f8a', '#4a7aaa', '#85b8e0'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { display: false } },
            }
        });
    </script>

</x-app-layout>