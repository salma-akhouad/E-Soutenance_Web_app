<x-app-layout>
    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Tableau de bord</span>
    </x-slot>

    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
                Thèses en attente de rapporteurs
            </h1>
            <p class="text-[12px] text-gray-400 mt-1">
                {{ $theses->count() }} thèse(s) validée(s) en attente de désignation
            </p>
        </div>
    </div>

    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden">
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="background:#FAFBFC;border-bottom:1px solid #EEF2F7">
                    <th class="th-cell">Code</th>
                    <th class="th-cell">Sujet</th>
                    <th class="th-cell">Directeur</th>
                    <th class="th-cell">Formation</th>
                    <th class="th-cell">Soumis le</th>
                </tr>
            </thead>
            <tbody>
                @forelse($theses as $these)
                    <tr class="tr-row">
                        <td class="td-cell">
                            <span style="font-family:monospace;font-size:10.5px;font-weight:700;color:#001429;background:#EFF6FF;padding:2px 7px;border-radius:4px">
                                {{ $these->cd_ths }}
                            </span>
                        </td>
                        <td class="td-cell" style="font-size:13px;font-weight:500;color:#1E293B">
                            {{ Str::limit($these->sjt_ths, 50) }}
                        </td>
                        <td class="td-cell" style="font-size:12px;color:#374151">
                            {{ $these->directeur?->lib_nom_per ?? '—' }}
                            {{ $these->directeur?->lib_pren_per ?? '' }}
                        </td>
                        <td class="td-cell" style="font-size:12px;color:#374151">
                            {{ Str::limit($these->formation?->intitule_form ?? '—', 25) }}
                        </td>
                        <td class="td-cell" style="font-size:12px;color:#94A3B8">
                            {{ $these->created_at?->format('d/m/Y') ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:48px;text-align:center;color:#94A3B8;font-size:13px">
                            Aucune thèse validée en attente.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('dashboard._styles')
</x-app-layout>
