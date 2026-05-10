<x-app-layout>
    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
                Mes demandes rapporteur
            </h1>
            <p class="text-[12px] text-gray-400 mt-1">{{ $demandes->count() }} demande(s) à traiter</p>
        </div>
    </div>

    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="background:#FAFBFC;border-bottom:1px solid #EEF2F7">
                    <th class="th-cell">Thèse</th>
                    <th class="th-cell">Sujet</th>
                    <th class="th-cell">État demande</th>
                    <th class="th-cell">Date</th>
                    <th class="th-cell" style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($demandes as $demande)
                    @php
                        $statut = $demande->statut_demande ?? 'en_attente';
                        $statutColors = [
                            'en_attente' => ['bg'=>'#FEF9C3','text'=>'#854D0E','label'=>'En attente'],
                            'acceptee'   => ['bg'=>'#DCFCE7','text'=>'#166534','label'=>'Acceptée'],
                            'refusee'    => ['bg'=>'#FEE2E2','text'=>'#991B1B','label'=>'Refusée'],
                        ];
                        $sColor = $statutColors[$statut] ?? ['bg'=>'#F1F5F9','text'=>'#64748B','label'=>$statut];
                    @endphp
                    <tr class="tr-row">
                        <td class="td-cell">
                            <span style="font-family:monospace;font-size:10.5px;font-weight:700;color:#001429;background:#EFF6FF;padding:2px 7px;border-radius:4px">
                                {{ $demande->these?->cd_ths ?? '—' }}
                            </span>
                        </td>
                        <td class="td-cell" style="font-size:13px;font-weight:500;color:#1E293B">
                            {{ Str::limit($demande->these?->sjt_ths ?? '—', 45) }}
                        </td>
                        <td class="td-cell">
                            <span style="font-size:11px;font-weight:600;background:{{ $sColor['bg'] }};color:{{ $sColor['text'] }};padding:3px 8px;border-radius:20px;white-space:nowrap">
                                {{ $sColor['label'] }}
                            </span>
                        </td>
                        <td class="td-cell" style="font-size:12px;color:#94A3B8">
                            {{ $demande->created_at?->format('d/m/Y') ?? '—' }}
                        </td>
                        <td class="td-cell" style="text-align:right">
                            @if(Route::has('demandes.show'))
                                <a href="{{ route('demandes.show', $demande->id) }}"
                                   style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none">
                                    Voir
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:48px;text-align:center;color:#94A3B8;font-size:13px">
                            Aucune demande pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('dashboard._styles')
</x-app-layout>
