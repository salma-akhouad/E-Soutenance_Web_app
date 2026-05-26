<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Demandes rapporteur</span>
    </x-slot>

    <div class="flex items-start justify-between mb-5">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900"
                style="font-family:'Source Serif 4',Georgia,serif">
                Demandes rapporteur
            </h1>
            <p class="text-[12px] text-gray-400 mt-1">
                Gestion des demandes de rapport par thèse
            </p>
        </div>
        @if(auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
            <a href="{{ route('demandes.create') }}"
               class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-4 py-2 rounded-lg transition-colors">
                + Nouvelle demande
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-5 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[12px] text-green-700">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg text-[12px] text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden"
         x-data="{ deleteId: null, showModal: false }">
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="background:#FAFBFC;border-bottom:1px solid #EEF2F7">
                    <th style="padding:9px 14px;text-align:left;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px;border-right:1px solid #EEF2F7">
                        ID
                    </th>
                    <th style="padding:9px 14px;text-align:left;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px;border-right:1px solid #EEF2F7">
                        Thèse
                    </th>
                    <th style="padding:9px 14px;text-align:left;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px;border-right:1px solid #EEF2F7">
                        Rapporteur
                    </th>
                    <th style="padding:9px 14px;text-align:left;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px;border-right:1px solid #EEF2F7">
                        Date demande
                    </th>
                    <th style="padding:9px 14px;text-align:left;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px;border-right:1px solid #EEF2F7">
                        Statut
                    </th>
                    @if(auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
                        <th style="padding:9px 14px;text-align:right;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px">
                            Actions
                        </th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($demandes as $demande)
                    <tr style="border-bottom:0.5px solid #F1F5F9;transition:background 0.1s"
                        onmouseover="this.style.background='#FAFBFD'"
                        onmouseout="this.style.background=''">

                        <td style="padding:10px 14px;border-right:1px solid #F1F5F9">
                            <span style="font-family:monospace;font-size:10.5px;font-weight:700;color:#001429;background:#EFF6FF;padding:2px 7px;border-radius:4px">
                                {{ $demande->id_dem_rap }}
                            </span>
                        </td>

                        <td style="padding:10px 14px;font-size:12px;color:#374151;border-right:1px solid #F1F5F9">
                            <span style="font-family:monospace;font-size:11px;font-weight:700;color:#001429">
                                {{ $demande->these->cd_ths ?? '—' }}
                            </span>
                        </td>

                        <td style="padding:10px 14px;font-size:13px;color:#374151;border-right:1px solid #F1F5F9">
                            {{ $demande->rapporteur->lib_nom_per ?? '—' }}
                            {{ $demande->rapporteur->lib_pren_per ?? '' }}
                        </td>

                        <td style="padding:10px 14px;font-size:12px;color:#94A3B8;border-right:1px solid #F1F5F9">
                            {{ $demande->date_dmrap?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td style="padding:10px 14px;border-right:1px solid #F1F5F9">
                            @php
                                $statutColors = [
                                    'envoye'      => ['bg'=>'#EFF6FF','text'=>'#1E40AF','label'=>'Envoyé'],
                                    'recu'        => ['bg'=>'#FFFBEB','text'=>'#92400E','label'=>'Reçu'],
                                    'favorable'   => ['bg'=>'#F0FDF4','text'=>'#15803D','label'=>'Favorable'],
                                    'defavorable' => ['bg'=>'#FFF5F5','text'=>'#B91C1C','label'=>'Défavorable'],
                                ];
                                $s = $statutColors[$demande->statut] ?? ['bg'=>'#F1F5F9','text'=>'#64748B','label'=>$demande->statut ?? '—'];
                            @endphp
                            <span style="font-size:11px;font-weight:600;background:{{ $s['bg'] }};color:{{ $s['text'] }};padding:3px 8px;border-radius:20px;white-space:nowrap">
                                {{ $s['label'] }}
                            </span>
                        </td>

                        @if(auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
                            <td style="padding:10px 14px;text-align:right">
                                <div style="display:flex;gap:5px;justify-content:flex-end;align-items:center">
                                    <a href="{{ route('demandes.edit', $demande->id_dem_rap) }}"
                                       style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none;white-space:nowrap">
                                        Éditer
                                    </a>
                                    <button @click="deleteId = {{ $demande->id_dem_rap }}; showModal = true"
                                            style="font-size:10.5px;font-weight:600;color:#B91C1C;border:0.5px solid #FECACA;background:#fff;padding:3px 8px;border-radius:5px;cursor:pointer;white-space:nowrap">
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ (auth()->user()->isDoyen() || auth()->user()->isChargeGestion()) ? 6 : 5 }}"
                            style="padding:48px;text-align:center;color:#94A3B8;font-size:13px;font-style:italic">
                            Aucune demande enregistrée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Modal suppression Alpine.js --}}
        <div x-show="showModal"
             class="fixed inset-0 z-50 flex items-center justify-center"
             style="display:none"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-[#001429]/20 backdrop-blur-sm"
                 @click="showModal = false"></div>
            <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-7 max-w-sm w-full mx-4 z-10"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                <h3 style="font-family:'Source Serif 4',Georgia,serif;font-size:16px;font-weight:600;color:#001429;margin-bottom:8px">
                    Supprimer cette demande
                </h3>
                <p style="font-size:13px;color:#64748B;margin-bottom:24px;line-height:1.6">
                    Confirmez-vous la suppression définitive de cette demande ? Cette action est irréversible.
                </p>
                <div class="flex gap-3 justify-end">
                    <button @click="showModal = false"
                            class="text-[12px] font-medium text-gray-500 border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                        Annuler
                    </button>
                    <form :action="'/demandes/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-[12px] font-semibold text-white bg-[#001429] hover:bg-[#002244] px-4 py-2 rounded-lg transition-colors">
                            Confirmer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
