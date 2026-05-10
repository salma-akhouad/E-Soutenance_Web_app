<x-app-layout>
    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
            Tableau de bord — Gestion
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">Vue d'ensemble des thèses et dossiers bloqués</p>
    </div>

    {{-- Cartes stats --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px">

        <div class="rounded-xl p-5 text-white" style="background:#001429;border:1px solid #0a3a6b">
            <div class="text-3xl font-bold">{{ $stats['total'] }}</div>
            <div class="text-[11px] font-semibold uppercase tracking-wider mt-2" style="opacity:.7">Total thèses</div>
        </div>

        <div class="rounded-xl p-5 text-white" style="background:#0a2540;border:1px solid #0a3a6b">
            <div class="text-3xl font-bold text-red-300">{{ $stats['bloques'] }}</div>
            <div class="text-[11px] font-semibold uppercase tracking-wider mt-2" style="opacity:.7">Dossiers bloqués</div>
        </div>

        <div class="rounded-xl p-5 text-white" style="background:#1d4ed8">
            <div class="text-3xl font-bold">{{ $stats['par_etat']->count() }}</div>
            <div class="text-[11px] font-semibold uppercase tracking-wider mt-2" style="opacity:.7">États distincts</div>
        </div>

    </div>

    {{-- Tableau par état --}}
    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#EEF2F7]">
            <h2 class="text-[13px] font-semibold text-gray-700">Répartition par état</h2>
        </div>

        @php
        $etatColors = [
            'depose'               => ['bg'=>'#FEF9C3','text'=>'#854D0E','label'=>'Déposé'],
            'verifie'              => ['bg'=>'#DBEAFE','text'=>'#1E40AF','label'=>'Vérifié'],
            'valide'               => ['bg'=>'#DCFCE7','text'=>'#166534','label'=>'Validé'],
            'rapporteurs_designes' => ['bg'=>'#EDE9FE','text'=>'#5B21B6','label'=>'Rapp. désignés'],
            'rapports_recus'       => ['bg'=>'#CCFBF1','text'=>'#0F766E','label'=>'Rapports reçus'],
            'soutenance_planifiee' => ['bg'=>'#E0F2FE','text'=>'#0369A1','label'=>'Soutenance planif.'],
            'soutenu'              => ['bg'=>'#F0FDF4','text'=>'#16A34A','label'=>'Soutenu'],
            'cloture'              => ['bg'=>'#F1F5F9','text'=>'#64748B','label'=>'Clôturé'],
        ];
        @endphp

        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="background:#FAFBFC;border-bottom:1px solid #EEF2F7">
                    <th class="th-cell">État</th>
                    <th class="th-cell" style="text-align:right">Nombre</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['par_etat'] as $etat => $total)
                    @php $color = $etatColors[$etat] ?? ['bg'=>'#F1F5F9','text'=>'#64748B','label'=>$etat]; @endphp
                    <tr class="tr-row">
                        <td class="td-cell">
                            <span style="font-size:11px;font-weight:600;background:{{ $color['bg'] }};color:{{ $color['text'] }};padding:3px 10px;border-radius:20px">
                                {{ $color['label'] }}
                            </span>
                        </td>
                        <td class="td-cell" style="text-align:right;font-weight:700;color:#001429;font-size:14px">
                            {{ $total }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="td-cell" style="text-align:center;color:#94A3B8">Aucune donnée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('dashboard._styles')
</x-app-layout>
