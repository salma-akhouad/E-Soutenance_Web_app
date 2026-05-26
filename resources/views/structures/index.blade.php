<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo; <span class="font-semibold text-[#001429]">Structures de recherche</span>
    </x-slot>

    <div class="flex items-start justify-between mb-5">
        <div>
            <h1 class="text-[20px] font-semibold text-gray-900"
                style="font-family:'Source Serif 4',Georgia,serif">
                Structures de recherche
            </h1>
            <p class="text-[12px] text-gray-400 mt-1">
                Gérer les laboratoires et unités de recherche
            </p>
        </div>
        @if(auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
            <a href="{{ route('structures.create') }}"
               class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-4 py-2 rounded-lg transition-colors">
                + Nouvelle structure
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
                    <th style="padding:9px 14px;text-align:left;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px;border-right:1px solid #EEF2F7">Code</th>
                    <th style="padding:9px 14px;text-align:left;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px;border-right:1px solid #EEF2F7">Libellé</th>
                    @if(auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
                        <th style="padding:9px 14px;text-align:right;font-size:10.5px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.6px">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($structures as $structure)
                    <tr style="border-bottom:0.5px solid #F1F5F9;transition:background 0.1s"
                        onmouseover="this.style.background='#FAFBFD'"
                        onmouseout="this.style.background=''">
                        <td style="padding:10px 14px;border-right:1px solid #F1F5F9">
                            <span style="font-family:monospace;font-size:10.5px;font-weight:700;color:#001429;background:#EFF6FF;padding:2px 7px;border-radius:4px">
                                {{ $structure->cd_sr }}
                            </span>
                        </td>
                        <td style="padding:10px 14px;font-size:13px;color:#374151;border-right:1px solid #F1F5F9">
                            {{ $structure->libelle_sr }}
                        </td>
                        @if(auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
                            <td style="padding:10px 14px;text-align:right">
                                <div style="display:flex;gap:5px;justify-content:flex-end">
                                    <a href="{{ route('structures.edit', $structure->cd_sr) }}"
                                       style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none;white-space:nowrap">
                                        Éditer
                                    </a>
                                    <button @click="deleteId = '{{ $structure->cd_sr }}'; showModal = true"
                                            style="font-size:10.5px;font-weight:600;color:#B91C1C;border:0.5px solid #FECACA;background:#fff;padding:3px 8px;border-radius:5px;cursor:pointer;white-space:nowrap">
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ (auth()->user()->isDoyen() || auth()->user()->isChargeGestion()) ? 3 : 2 }}"
                            style="padding:48px;text-align:center;color:#94A3B8;font-size:13px;font-style:italic">
                            Aucune structure enregistrée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Modal suppression --}}
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center" style="display:none"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-[#001429]/20 backdrop-blur-sm" @click="showModal = false"></div>
            <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-7 max-w-sm w-full mx-4 z-10"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                <h3 style="font-family:'Source Serif 4',Georgia,serif;font-size:16px;font-weight:600;color:#001429;margin-bottom:8px">
                    Supprimer cette structure
                </h3>
                <p style="font-size:13px;color:#64748B;margin-bottom:24px;line-height:1.6">
                    Confirmez-vous la suppression ? Cette action est irréversible.
                </p>
                <div class="flex gap-3 justify-end">
                    <button @click="showModal = false"
                            class="text-[12px] font-medium text-gray-500 border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                        Annuler
                    </button>
                    <form :action="'/structures/' + deleteId" method="POST">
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
