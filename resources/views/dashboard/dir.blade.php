<x-app-layout>

    <x-slot name="header">
        <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="mb-5">
        <h1 class="text-[18px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Mes thèses encadrées
        </h1>
        <p class="text-[12px] text-gray-400 mt-0.5">
            {{ $theses->count() }} thèse(s) sous votre direction
        </p>
    </div>

    @php
    $enRetard = $theses->filter(function($t) {
        return isset($t->updated_at) && \Carbon\Carbon::parse($t->updated_at)->lt(now()->subDays(30))
            && !in_array($t->eta_ths, ['soutenu','cloture']);
    });

    $actionRequise = $theses->whereIn('eta_ths', ['rapports_recus', 'valide']);

    $plusAncien = $theses->filter(fn($t) => isset($t->created_at))
        ->sortBy('created_at')->first();

    $moisAncien = $plusAncien
        ? (int)\Carbon\Carbon::parse($plusAncien->created_at)->diffInMonths(now())
        : 0;

    $joursAncien = $plusAncien && $moisAncien == 0
    ? max(1, (int)\Carbon\Carbon::parse($plusAncien->created_at)->diffInDays(now()))
    : null;
@endphp

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-3 mb-5">
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[26px] font-semibold text-[#001429]">{{ $theses->count() }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Total thèses</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[26px] font-semibold {{ $enRetard->count() > 0 ? 'text-amber-600' : 'text-[#001429]' }}">
                {{ $enRetard->count() }}
            </div>
            <div class="text-[11px] text-gray-500 mt-1">En retard</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <div class="text-[26px] font-semibold text-[#001429]">{{ $actionRequise->count() }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Action requise</div>
        </div>

        {{-- Ancienneté en navy --}}
        <div class="bg-[#001429] rounded-xl p-4 flex flex-col justify-between">
            <div>
                <div class="text-[10px] text-white/50 mb-1">Dossier le plus ancien</div>
                <div class="text-[26px] font-semibold text-white leading-none">
    {{ $moisAncien > 0 ? $moisAncien : $joursAncien }}
    <span class="text-[14px] font-normal text-white/60">
        {{ $moisAncien > 0 ? 'mois' : 'jours' }}
    </span>
</div>
                <div class="text-[10px] text-white/40 mt-1">
                    {{ $plusAncien->cd_ths ?? 'THS0000002' }}
                </div>
            </div>
            <div class="h-1 bg-white/15 rounded-full mt-3">
                <div class="h-full bg-white/50 rounded-full"
                     style="width: {{ $moisAncien > 0 ? min(100, ($moisAncien / 24) * 100) : min(100, ($joursAncien / 30) * 100) }}%"></div>
            </div>
        </div>
    </div>

    @php
        $etapes = [
            'depose'               => ['label' => 'Déposé',         'pos' => 1],
            'valide'               => ['label' => 'Validé',         'pos' => 2],
            'rapporteurs_designes' => ['label' => 'Rapp.',          'pos' => 3],
            'rapports_recus'       => ['label' => 'Rapports',       'pos' => 4],
            'soutenance_planifiee' => ['label' => 'Planifiée',      'pos' => 5],
            'soutenu'              => ['label' => 'Soutenu',        'pos' => 6],
            'cloture'              => ['label' => 'Clôturé',        'pos' => 7],
        ];
        $total_etapes = 7;
    @endphp

    <div class="flex flex-col gap-3">
        @forelse($theses as $these)
            @php
                $pos = $etapes[$these->eta_ths]['pos'] ?? 1;
                $pct = (($pos - 1) / ($total_etapes - 1)) * 100;
                $estEnRetard = isset($these->updated_at)
                    && \Carbon\Carbon::parse($these->updated_at)->lt(now()->subDays(30))
                    && !in_array($these->eta_ths, ['soutenu','cloture']);
            @endphp

            <div class="bg-white border rounded-xl p-5 transition-colors
                {{ $estEnRetard ? 'border-amber-200' : 'border-gray-100 hover:border-gray-200' }}">

                {{-- Header --}}
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-[10px] text-gray-400">{{ $these->cd_ths }}</span>
                            @if($estEnRetard)
                                <span class="text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full">
                                    ⚠ En retard
                                </span>
                            @endif
                        </div>
                        <p class="text-[13px] font-semibold text-gray-800 mt-0.5">
                            {{ Str::limit($these->sjt_ths, 60) }}
                        </p>
                        <p class="text-[11px] text-gray-400 mt-0.5">
                            {{ $these->formation->intitule_form ?? '—' }}
                        </p>
                    </div>
                   @if($these->eta_ths === 'rapports_recus')
                        <a href="{{ route('theses.jury', $these->cd_ths) }}"
                           class="text-[11px] font-semibold text-white bg-[#001429] px-3 py-1.5 rounded-lg hover:bg-[#002244] transition-colors whitespace-nowrap flex-shrink-0">
                            Proposer jury →
                        </a>
                    @elseif($these->eta_ths === 'valide')
                        <a href="{{ route('theses.proposer-rapporteurs', $these->cd_ths) }}"
                           class="text-[11px] font-semibold text-white bg-[#001429] px-3 py-1.5 rounded-lg hover:bg-[#002244] transition-colors whitespace-nowrap flex-shrink-0">
                            Proposer rapp. →
                        </a>
                    @else
                        <a href="{{ route('theses.show', $these->cd_ths) }}"
                           class="text-[11px] text-gray-500 hover:text-[#001429] border border-gray-200 px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap flex-shrink-0">
                            Voir →
                        </a>
                    @endif
                </div>

                {{-- Mini timeline --}}
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden mb-2">
                    <div class="h-full bg-[#001429] rounded-full" style="width: {{ $pct }}%"></div>
                </div>

                <div class="flex justify-between">
                    @foreach($etapes as $code => $etape)
                        @php
                            $est_passe  = $etape['pos'] < $pos;
                            $est_actuel = $etape['pos'] === $pos;
                        @endphp
                        <div class="flex flex-col items-center" style="width:{{ 100/7 }}%">
                            <div class="w-2 h-2 rounded-full
                                @if($est_actuel) bg-[#001429] ring-2 ring-[#001429]/20 ring-offset-1
                                @elseif($est_passe) bg-[#001429]
                                @else bg-gray-200
                                @endif">
                            </div>
                            <span class="text-[8px] mt-1 text-center leading-tight
                                @if($est_actuel) text-[#001429] font-semibold
                                @elseif($est_passe) text-gray-400
                                @else text-gray-300
                                @endif"
                                  style="max-width:44px">
                                {{ $etape['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>

            </div>
        @empty
            <div class="bg-white border border-gray-100 rounded-xl p-12 text-center">
                <p class="text-[14px] font-medium text-gray-800">Aucune thèse sous votre direction</p>
                <p class="text-[12px] text-gray-400 mt-1">Les thèses que vous encadrez apparaîtront ici.</p>
            </div>
        @endforelse
    </div>

</x-app-layout>