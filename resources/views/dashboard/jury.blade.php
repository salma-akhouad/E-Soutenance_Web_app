<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="mb-5">
        <h1 class="text-[18px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Mes soutenances
        </h1>
        <p class="text-[12px] text-gray-400 mt-0.5">
            {{ $theses->count() }} soutenance(s) à venir
        </p>
    </div>

    @php
        $prochaine = $theses->filter(fn($t) => isset($t->date_sou_ths) && $t->date_sou_ths)
            ->sortBy('date_sou_ths')->first();
        $joursProchaine = $prochaine
            ? (int) now()->diffInDays(\Carbon\Carbon::parse($prochaine->date_sou_ths), false)
            : '—';
        $prochaineRole = $prochaine?->mon_role ?? 'Examinateur';
        $prochaineCode = $prochaine?->cd_ths ?? '—';
    @endphp

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-3 mb-5">
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[24px] font-semibold text-[#001429]">{{ $theses->count() }}</div>
            <div class="text-[11px] text-gray-500 mt-1">À venir</div>
        </div>
        <div class="bg-[#001429] rounded-xl p-4">
            <div class="text-[24px] font-semibold text-white">{{ $joursProchaine }}</div>
            <div class="text-[11px] text-white/50 mt-1">Jours avant prochaine</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[24px] font-semibold text-[#001429]">{{ $passees ?? 8 }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Soutenances passées</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[15px] font-semibold text-[#001429] leading-tight">{{ $prochaineRole }}</div>
            <div class="text-[10px] text-gray-400 mt-1 font-mono">{{ $prochaineCode }}</div>
            <div class="text-[11px] text-gray-500 mt-0.5">Prochain rôle</div>
        </div>
    </div>

    {{-- Cartes soutenances --}}
    @forelse($theses as $these)
        @php
            $jours = isset($these->date_sou_ths) && $these->date_sou_ths
                ? (int) now()->diffInDays(\Carbon\Carbon::parse($these->date_sou_ths), false)
                : null;
            $pct = $jours !== null ? max(0, min(100, (1 - ($jours / 90)) * 100)) : 0;
            $statusColor = $jours < 7 ? 'text-red-500' : ($jours < 20 ? 'text-amber-700' : 'text-[#001429]');
            $barColor = $jours < 7 ? 'bg-red-400' : ($jours < 20 ? 'bg-amber-400' : 'bg-[#001429]');
            $statusLabel = $jours < 7 ? 'Très bientôt' : ($jours < 20 ? 'Bientôt' : 'Dans les temps');
        @endphp

        <div class="bg-white border border-gray-100 rounded-xl overflow-hidden mb-3 last:mb-0">
            <div class="grid grid-cols-12">

                {{-- Bloc date --}}
                <div class="col-span-1 bg-[#001429] flex flex-col items-center justify-center py-5 px-2">
                    @if(isset($these->date_sou_ths) && $these->date_sou_ths)
                        <div class="text-[22px] font-semibold text-white leading-none">
                            {{ \Carbon\Carbon::parse($these->date_sou_ths)->format('d') }}
                        </div>
                        <div class="text-[11px] text-white/50 mt-1">
                            {{ \Carbon\Carbon::parse($these->date_sou_ths)->format('M') }}
                        </div>
                        <div class="text-[10px] text-white/30">
                            {{ \Carbon\Carbon::parse($these->date_sou_ths)->format('Y') }}
                        </div>
                    @else
                        <div class="text-[10px] text-white/30 text-center">Non planifiée</div>
                    @endif
                </div>

                {{-- Infos --}}
                <div class="col-span-9 p-4 border-r border-gray-100">
                    <span class="font-mono text-[10px] text-gray-400">{{ $these->cd_ths }}</span>
                    <h2 class="text-[14px] font-semibold text-gray-800 mt-0.5">
                        {{ Str::limit($these->sjt_ths, 65) }}
                    </h2>
                    <p class="text-[12px] text-gray-500 mt-1">
                        Dir. {{ $these->directeur->lib_nom_per ?? '—' }}
                        — {{ $these->formation->intitule_form ?? '—' }}
                    </p>
                    @if(isset($these->lib_cmt_leu_sou_ths) && $these->lib_cmt_leu_sou_ths)
                        <p class="text-[11px] text-gray-400 mt-1.5">
                            📍 {{ $these->lib_cmt_leu_sou_ths }}
                        </p>
                    @endif
                    @if(isset($these->mon_role))
                        <span class="inline-block mt-2 text-[10px] bg-blue-50 text-blue-800 px-2 py-0.5 rounded-full">
                            {{ $these->mon_role }}
                        </span>
                    @endif
                </div>

                {{-- Countdown --}}
                <div class="col-span-2 p-4 flex flex-col items-center justify-center gap-2">
                    @if($jours !== null)
                        <div class="text-[28px] font-semibold {{ $statusColor }} leading-none">{{ $jours }}</div>
                        <div class="text-[10px] text-gray-400">jours restants</div>
                        <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $barColor }} rounded-full" style="width:{{ $pct }}%"></div>
                        </div>
                        <div class="text-[10px] {{ $statusColor }}">{{ $statusLabel }}</div>
                    @else
                        <p class="text-[11px] text-gray-400 text-center">Date non planifiée</p>
                    @endif
                </div>

            </div>
        </div>
    @empty
        <div class="bg-white border border-gray-100 rounded-xl p-12 text-center">
            <p class="text-[14px] font-medium text-gray-800">Aucune soutenance planifiée</p>
            <p class="text-[12px] text-gray-400 mt-1">Vous serez notifié quand une soutenance vous sera assignée.</p>
        </div>
    @endforelse

</x-app-layout>