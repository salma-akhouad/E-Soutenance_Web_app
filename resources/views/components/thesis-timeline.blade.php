@php
    $indexActuel = $indexEtatActuel();
@endphp

<div class="w-full py-4">
    <div class="flex items-start justify-between relative">

        {{-- Ligne de connexion --}}
        <div class="absolute top-4 left-0 right-0 h-[2px] bg-gray-200 z-0"></div>
        <div class="absolute top-4 left-0 h-[2px] bg-[#001429] z-0 transition-all duration-500"
             style="width: {{ $indexActuel > 0 ? ($indexActuel / (count($etapes) - 1)) * 100 : 0 }}%">
        </div>

        {{-- Étapes --}}
        @foreach($etapes as $i => $etape)
            @php
                $estPasse  = $i < $indexActuel;
                $estActuel = $i === $indexActuel;
                $estFutur  = $i > $indexActuel;
            @endphp

            <div class="flex flex-col items-center z-10 flex-1">

                {{-- Cercle --}}
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-[11px] font-bold border-2 transition-all
                    @if($estPasse)  bg-[#001429] border-[#001429] text-white
                    @elseif($estActuel) bg-white border-[#001429] text-[#001429] ring-4 ring-[#001429]/20
                    @else bg-white border-gray-300 text-gray-300
                    @endif">
                    @if($estPasse)
                        ✓
                    @else
                        {{ $i + 1 }}
                    @endif
                </div>

                {{-- Label --}}
                <div class="mt-2 text-center">
                    <p class="text-[10px] font-semibold leading-tight
                        @if($estPasse)  text-[#001429]
                        @elseif($estActuel) text-[#001429]
                        @else text-gray-400
                        @endif"
                       style="max-width: 70px">
                        {{ $etape['label'] }}
                    </p>
                    @if($estActuel)
                        <span class="inline-block mt-1 text-[9px] bg-[#001429] text-white px-1.5 py-0.5 rounded-full">
                            En cours
                        </span>
                    @endif
                </div>

            </div>
        @endforeach

    </div>
</div>