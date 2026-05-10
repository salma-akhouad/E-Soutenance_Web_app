<x-app-layout>
    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
            Mon dossier de thèse
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">Suivi de l'avancement de votre thèse</p>
    </div>

    @if(!$these)
        <div class="bg-white border border-[#E8EDF3] rounded-xl p-10 text-center">
            <div class="text-[13px] text-gray-400">Aucune thèse enregistrée pour votre compte.</div>
            <p class="text-[12px] text-gray-300 mt-1">Contactez le service de gestion pour enregistrer votre dossier.</p>
        </div>
    @else

    @php
    $etatColors = [
        'depose'               => ['bg'=>'#FEF9C3','text'=>'#854D0E','label'=>'Déposé'],
        'verifie'              => ['bg'=>'#DBEAFE','text'=>'#1E40AF','label'=>'Vérifié'],
        'valide'               => ['bg'=>'#DCFCE7','text'=>'#166534','label'=>'Validé'],
        'rapporteurs_designes' => ['bg'=>'#EDE9FE','text'=>'#5B21B6','label'=>'Rapporteurs désignés'],
        'rapports_recus'       => ['bg'=>'#CCFBF1','text'=>'#0F766E','label'=>'Rapports reçus'],
        'soutenance_planifiee' => ['bg'=>'#E0F2FE','text'=>'#0369A1','label'=>'Soutenance planifiée'],
        'soutenu'              => ['bg'=>'#F0FDF4','text'=>'#16A34A','label'=>'Soutenu'],
        'cloture'              => ['bg'=>'#F1F5F9','text'=>'#64748B','label'=>'Clôturé'],
    ];
    $etapes = ['depose','verifie','valide','rapporteurs_designes','rapports_recus','soutenance_planifiee','soutenu','cloture'];
    $currentIndex = array_search($these->eta_ths, $etapes);
    $color = $etatColors[$these->eta_ths] ?? ['bg'=>'#F1F5F9','text'=>'#64748B','label'=>$these->eta_ths];

    $prochaine = isset($etapes[$currentIndex + 1])
        ? ($etatColors[$etapes[$currentIndex + 1]]['label'] ?? $etapes[$currentIndex + 1])
        : 'Processus terminé';
    @endphp

    {{-- Carte état --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px">

        <div class="bg-white border border-[#E8EDF3] rounded-xl p-5">
            <div class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 mb-3">État actuel</div>
            <span style="font-size:13px;font-weight:700;background:{{ $color['bg'] }};color:{{ $color['text'] }};padding:5px 14px;border-radius:20px">
                {{ $color['label'] }}
            </span>
        </div>

        <div class="bg-white border border-[#E8EDF3] rounded-xl p-5">
            <div class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 mb-3">Prochaine étape</div>
            <div class="text-[13px] font-semibold text-gray-700">{{ $prochaine }}</div>
        </div>

    </div>

    {{-- Détails thèse --}}
    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#EEF2F7]">
            <h2 class="text-[13px] font-semibold text-gray-700">Informations sur la thèse</h2>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0">

            <div class="px-5 py-4 border-b border-r border-[#F1F5F9]">
                <div class="text-[10px] uppercase tracking-wider text-gray-400 mb-1">Code thèse</div>
                <div class="text-[13px] font-mono font-bold text-[#001429]">{{ $these->cd_ths }}</div>
            </div>

            <div class="px-5 py-4 border-b border-[#F1F5F9]">
                <div class="text-[10px] uppercase tracking-wider text-gray-400 mb-1">Soumis le</div>
                <div class="text-[13px] text-gray-700">{{ $these->created_at?->format('d/m/Y') ?? '—' }}</div>
            </div>

            <div class="px-5 py-4 border-b border-r border-[#F1F5F9]">
                <div class="text-[10px] uppercase tracking-wider text-gray-400 mb-1">Directeur</div>
                <div class="text-[13px] text-gray-700">
                    {{ $these->directeur?->lib_nom_per ?? '—' }} {{ $these->directeur?->lib_pren_per ?? '' }}
                </div>
            </div>

            <div class="px-5 py-4 border-b border-[#F1F5F9]">
                <div class="text-[10px] uppercase tracking-wider text-gray-400 mb-1">Formation</div>
                <div class="text-[13px] text-gray-700">{{ $these->formation?->intitule_form ?? '—' }}</div>
            </div>

            <div class="px-5 py-4 border-r border-[#F1F5F9]" style="grid-column:span 2">
                <div class="text-[10px] uppercase tracking-wider text-gray-400 mb-1">Sujet</div>
                <div class="text-[13px] font-medium text-gray-800">{{ $these->sjt_ths }}</div>
            </div>

        </div>
    </div>

    @endif

    @include('dashboard._styles')
</x-app-layout>
