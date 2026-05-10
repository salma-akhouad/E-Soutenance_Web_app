<x-app-layout>
    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
                Mes thèses dirigées
            </h1>
            <p class="text-[12px] text-gray-400 mt-1">{{ $theses->count() }} thèse(s) sous votre direction</p>
        </div>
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

    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="background:#FAFBFC;border-bottom:1px solid #EEF2F7">
                    <th class="th-cell">Code</th>
                    <th class="th-cell">Sujet</th>
                    <th class="th-cell">Formation</th>
                    <th class="th-cell">État</th>
                    <th class="th-cell">Soumis le</th>
                    <th class="th-cell" style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($theses as $these)
                    @php $color = $etatColors[$these->eta_ths] ?? ['bg'=>'#F1F5F9','text'=>'#64748B','label'=>$these->eta_ths]; @endphp
                    <tr class="tr-row">
                        <td class="td-cell">
                            <span style="font-family:monospace;font-size:10.5px;font-weight:700;color:#001429;background:#EFF6FF;padding:2px 7px;border-radius:4px">
                                {{ $these->cd_ths }}
                            </span>
                        </td>
                        <td class="td-cell" style="font-size:13px;font-weight:500;color:#1E293B">
                            {{ Str::limit($these->sjt_ths, 45) }}
                        </td>
                        <td class="td-cell" style="font-size:12px;color:#374151">
                            {{ Str::limit($these->formation?->intitule_form ?? '—', 25) }}
                        </td>
                        <td class="td-cell">
                            <span style="font-size:11px;font-weight:600;background:{{ $color['bg'] }};color:{{ $color['text'] }};padding:3px 8px;border-radius:20px;white-space:nowrap">
                                {{ $color['label'] }}
                            </span>
                        </td>
                        <td class="td-cell" style="font-size:12px;color:#94A3B8">
                            {{ $these->created_at?->format('d/m/Y') ?? '—' }}
                        </td>
                        <td class="td-cell" style="text-align:right">
                            <a href="{{ route('theses.show', $these->cd_ths) }}"
                               style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none">
                                Voir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:48px;text-align:center;color:#94A3B8;font-size:13px">
                            Aucune thèse sous votre direction.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('dashboard._styles')
</x-app-layout>
