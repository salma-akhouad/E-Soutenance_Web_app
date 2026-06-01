<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Statistiques</span>
    </x-slot>

    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-[18px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
                Statistiques & Rapports
            </h1>
            <p class="text-[12px] text-gray-400 mt-0.5">Analyse globale du système doctoral</p>
        </div>
        <a href="{{ route('dashboard') }}"
            class="text-[12px] text-gray-500 border border-gray-200 hover:border-[#001429] px-4 py-1.5 rounded-lg transition-colors">
            ← Tableau de bord
        </a>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-5 gap-3 mb-4">
        @foreach ([['label' => 'Total thèses', 'val' => $stats['total'], 'color' => 'text-[#001429]', 'bg' => 'bg-white border border-gray-100'], ['label' => 'En cours', 'val' => $stats['en_cours'], 'color' => 'text-[#001429]', 'bg' => 'bg-white border border-gray-100'], ['label' => 'Soutenues', 'val' => $stats['soutenues'], 'color' => 'text-green-700', 'bg' => 'bg-white border border-gray-100'], ['label' => 'Clôturées', 'val' => $stats['cloturees'], 'color' => 'text-[#001429]', 'bg' => 'bg-white border border-gray-100'], ['label' => 'Taux de réussite', 'val' => $stats['taux_reussite'] . '%', 'color' => 'text-white', 'bg' => 'bg-[#001429]']] as $s)
            <div class="{{ $s['bg'] }} rounded-xl p-4">
                <div class="text-[24px] font-semibold {{ $s['color'] }}">{{ $s['val'] }}</div>
                <div class="text-[11px] mt-1 {{ $s['color'] === 'text-white' ? 'text-white/50' : 'text-gray-500' }}">
                    {{ $s['label'] }}
                </div>
            </div>
        @endforeach
    </div>

    {{-- Ligne 1 : courbe évolution + barres formations --}}
    <div class="grid grid-cols-2 gap-3 mb-3">

        {{-- Courbe évolution --}}
        <div class="bg-white border border-gray-100 rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-[13px] font-semibold text-gray-800">Évolution mensuelle</p>
                    <p class="text-[11px] text-gray-400">Déposées, validées et soutenues</p>
                </div>
                <div class="flex gap-3">
                    @foreach ([['#001429', 'Déposées'], ['#4a7aaa', 'Validées'], ['#85b8e0', 'Soutenues']] as $l)
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-0.5 rounded" style="background:{{ $l[0] }}"></div>
                            <span class="text-[10px] text-gray-500">{{ $l[1] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div style="position:relative;height:180px">
                <canvas id="evolutionChart" role="img"
                    aria-label="Évolution mensuelle des thèses déposées validées et soutenues">
                    Données d'évolution mensuelle.
                </canvas>
            </div>
        </div>

        {{-- Barres par formation --}}
        <div class="bg-white border border-gray-100 rounded-xl p-5">
            <p class="text-[13px] font-semibold text-gray-800 mb-1">Thèses par formation</p>
            <p class="text-[11px] text-gray-400 mb-4">Répartition par filière doctorale</p>
            @php $maxF = count($parFormation) > 0 ? max(array_column($parFormation, 'nb')) : 1; @endphp
            @foreach ($parFormation as $f)
                <div class="flex items-center gap-3 mb-3 last:mb-0">
                    <span class="text-[11px] text-gray-500 flex-shrink-0" style="width:180px;text-align:right">
                        {{ $f['label'] }}
                    </span>
                    <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-[#001429] rounded-full transition-all"
                            style="width:{{ ($f['nb'] / $maxF) * 100 }}%"></div>
                    </div>
                    <span class="text-[12px] font-semibold text-gray-800 w-4">{{ $f['nb'] }}</span>
                </div>
            @endforeach
        </div>

    </div>

    {{-- Ligne 2 : directeurs + recherche --}}
    <div class="grid grid-cols-2 gap-3 mb-3">

        {{-- Directeurs actifs --}}
        <div class="bg-white border border-gray-100 rounded-xl p-5">
            <p class="text-[13px] font-semibold text-gray-800 mb-1">Directeurs les plus actifs</p>
            <p class="text-[11px] text-gray-400 mb-4">Nombre de thèses encadrées</p>
            <div style="position:relative;height:180px">
                <canvas id="directeursChart" role="img"
                    aria-label="Classement des directeurs par nombre de thèses encadrées">
                    Classement directeurs.
                </canvas>
            </div>
        </div>

        {{-- Recherche par enseignant --}}
        <div class="bg-white border border-gray-100 rounded-xl p-5">
            <p class="text-[13px] font-semibold text-gray-800 mb-1">Recherche par enseignant</p>
            <p class="text-[11px] text-gray-400 mb-4">Historique des participations</p>

            <input type="text" id="searchInput" placeholder="Nom de l'enseignant..."
                class="w-full text-[12px] border border-gray-200 rounded-lg px-3 py-2 mb-4 focus:outline-none focus:border-[#001429]">

            <div id="searchResults">
                @foreach ($directeurs as $dir)
                    <div class="search-item flex items-center gap-3 py-2 border-b border-gray-50 last:border-0"
    data-name="{{ strtolower($dir['label']) }}">
    <div class="w-7 h-7 rounded-lg bg-[#001429] flex items-center justify-center flex-shrink-0">
        <span class="text-[9px] font-bold text-white">
            {{ strtoupper(substr($dir['label'], 0, 2)) }}
        </span>
    </div>
    <div class="flex-1">
        <p class="text-[12px] font-medium text-gray-800">{{ $dir['label'] }}</p>
        <p class="text-[10px] text-gray-400">{{ $dir['nb'] }} thèse(s) encadrée(s)</p>
    </div>
    <div class="flex items-center gap-2">
        <span class="text-[11px] font-semibold text-[#001429]">{{ $dir['nb'] }}</span>
        @if(isset($dir['cd_per']))
        <a href="{{ route('theses.index', ['personnel_dir' => $dir['cd_per']]) }}"
           class="text-[10px] text-gray-400 border border-gray-200 px-2 py-0.5 rounded hover:border-[#001429] hover:text-[#001429] transition-colors">
            Voir →
        </a>
        @endif
    </div>
</div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Ligne 3 : rapporteurs --}}
    <div class="bg-white border border-gray-100 rounded-xl p-5">
        <p class="text-[13px] font-semibold text-gray-800 mb-1">Rapporteurs les plus sollicités</p>
        <p class="text-[11px] text-gray-400 mb-4">Nombre de rapports rédigés</p>
        @php $maxP = count($personnels) > 0 ? max(array_column($personnels, 'nb')) : 1; @endphp
        <div class="grid grid-cols-3 gap-4">
            @foreach ($personnels as $p)
                <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
                    <div class="w-8 h-8 rounded-lg bg-[#001429] flex items-center justify-center flex-shrink-0">
                        <span class="text-[9px] font-bold text-white">
                            {{ strtoupper(substr($p['label'], 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[12px] font-medium text-gray-800 truncate">{{ $p['label'] }}</p>
                        <div class="h-1.5 bg-gray-200 rounded-full mt-1.5 overflow-hidden">
                            <div class="h-full bg-[#001429] rounded-full"
                                style="width:{{ ($p['nb'] / $maxP) * 100 }}%"></div>
                        </div>
                    </div>
                    <span class="text-[14px] font-semibold text-[#001429]">{{ $p['nb'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Scripts Chart.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
    <script>
        const isDark = matchMedia('(prefers-color-scheme: dark)').matches;
        const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
        const textColor = isDark ? 'rgba(255,255,255,0.4)' : 'rgba(0,0,0,0.35)';

        const mois = @json(array_column($parMois, 'label'));
        const deposes = @json(array_column($parMois, 'depose'));
        const valides = @json(array_column($parMois, 'valide'));
        const soutenus = @json(array_column($parMois, 'soutenu'));

        // Courbe évolution
        new Chart(document.getElementById('evolutionChart'), {
            type: 'line',
            data: {
                labels: mois,
                datasets: [{
                        label: 'Déposées',
                        data: deposes,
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
                        data: valides,
                        borderColor: '#4a7aaa',
                        backgroundColor: 'rgba(74,122,170,0.05)',
                        borderWidth: 2,
                        borderDash: [4, 2],
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#4a7aaa',
                    },
                    {
                        label: 'Soutenues',
                        data: soutenus,
                        borderColor: '#85b8e0',
                        backgroundColor: 'rgba(133,184,224,0.05)',
                        borderWidth: 2,
                        borderDash: [2, 2],
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#85b8e0',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                size: 10
                            }
                        },
                        border: {
                            display: false
                        }
                    },
                    y: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                size: 10
                            },
                            stepSize: 2
                        },
                        border: {
                            display: false
                        },
                        beginAtZero: true
                    }
                }
            }
        });

        // Barres directeurs
        new Chart(document.getElementById('directeursChart'), {
            type: 'bar',
            data: {
                labels: @json(array_column($directeurs, 'label')),
                datasets: [{
                    label: 'Thèses',
                    data: @json(array_column($directeurs, 'nb')),
                    backgroundColor: ['#001429', '#0d3060', '#1a4f8a', '#2e6eb0', '#4a7aaa'],
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                size: 9
                            },
                            maxRotation: 20
                        },
                        border: {
                            display: false
                        },
                    },
                    y: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                size: 10
                            },
                            stepSize: 1
                        },
                        border: {
                            display: false
                        },
                        beginAtZero: true,
                    }
                }
            }
        });

        // Recherche par enseignant
        document.getElementById('searchInput').addEventListener('input', function() {
            const val = this.value.toLowerCase();
            document.querySelectorAll('.search-item').forEach(item => {
                item.style.display = item.dataset.name.includes(val) ? '' : 'none';
            });
        });
    </script>

    {{-- Activer le lien stats dans le dashboard --}}
    @once
        @push('scripts')
        @endpush
    @endonce

</x-app-layout>
