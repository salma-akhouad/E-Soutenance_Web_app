<x-app-layout>
    <x-slot name="header">Organismes</x-slot>

    <style>
        * { font-family: 'Segoe UI', system-ui, sans-serif; }
        .btn-action {
            display: inline-flex; align-items: center;
            font-size: 12px; font-weight: 600;
            padding: 8px 18px; border-radius: 8px;
            border: 1px solid transparent; cursor: pointer;
            transition: all 0.15s; text-decoration: none;
            white-space: nowrap;
        }
        .btn-navy { background: #001429; color: #fff; border-color: #001429; }
        .btn-navy:hover { background: #002244; box-shadow: 0 4px 14px rgba(0,20,41,0.25); transform: translateY(-1px); }
        .btn-muted { background: #F8FAFC; color: #475569; border-color: #E2E8F0; }
        .btn-muted:hover { background: #F1F5F9; transform: translateY(-1px); }
    </style>

    <div class="max-w-7xl mx-auto py-6"
         x-data="{
             open: false,
             title: '',
             message: '',
             action: '',
             openModal(title, message, action) {
                 this.title = title;
                 this.message = message;
                 this.action = action;
                 this.open = true;
             },
             confirm() { this.$refs.confirmForm.submit(); }
         }"
         x-on:open-modal.window="openModal($event.detail.title, $event.detail.message, $event.detail.action)">

        {{-- Section Alertes --}}
        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-l-2 border-l-green-500 text-green-700 rounded-lg text-[12px]">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 px-4 py-3 bg-red-50 border border-l-2 border-l-red-500 text-red-700 rounded-lg text-[12px]">
                ✕ {{ session('error') }}
            </div>
        @endif

        {{-- Header de la page --}}
        <div class="flex items-center justify-between mb-5">
            <div>
                <h1 class="text-[20px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
                    Liste des Organismes
                </h1>
            </div>
            <a href="{{ route('organismes.create') }}" class="btn-action btn-navy">+ Ajouter</a>
        </div>

        {{-- Table --}}
        <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-[13px]">
                <thead>
                    <tr class="border-b border-[#E8EDF3] bg-[#FAFBFC]">
                        <th class="text-left px-4 py-3 text-[10.5px] font-bold text-gray-400 uppercase tracking-wider">Code</th>
                        <th class="text-left px-4 py-3 text-[10.5px] font-bold text-gray-400 uppercase tracking-wider">Abréviation</th>
                        <th class="text-left px-4 py-3 text-[10.5px] font-bold text-gray-400 uppercase tracking-wider">Intitulé</th>
                        <th class="text-left px-4 py-3 text-[10.5px] font-bold text-gray-400 uppercase tracking-wider">Ville</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse($organismes as $o)
                        <tr class="hover:bg-[#FAFBFD] transition-colors">
                            <td class="px-4 py-3 text-gray-400 font-mono text-[11px]">{{ $o->cd_org }}</td>
                            <td class="px-4 py-3 font-semibold text-[#1E293B]">{{ $o->abrev_org ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-500 text-[12px]">{{ $o->intitule_org }}</td>
                            <td class="px-4 py-3 text-gray-500 text-[12px]">{{ $o->ville_org ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1 justify-end">
                                    <a href="{{ route('organismes.show', $o->cd_org) }}" 
                                       style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none">
                                        Voir
                                    </a>
                                    <a href="{{ route('organismes.edit', $o->cd_org) }}" 
                                       style="font-size:10.5px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:3px 8px;border-radius:5px;text-decoration:none">
                                        Éditer
                                    </a>
                                    <button 
                                        @click="$dispatch('open-modal', {
                                            title: 'Supprimer cet organisme',
                                            message: 'Confirmez-vous la suppression de {{ addslashes($o->abrev_org) }} ? Cette action est irréversible.',
                                            action: '{{ route('organismes.destroy', $o->cd_org) }}'
                                        })"
                                        style="font-size:10.5px;font-weight:600;color:#B91C1C;border:0.5px solid #FECACA;background:#fff;padding:3px 8px;border-radius:5px;cursor:pointer">
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-400 text-[13px]">
                                Aucun organisme trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $organismes->links() }}</div>

        {{-- Modal de confirmation --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center"
             style="display:none" x-cloak>

            <div class="absolute inset-0 bg-[#001429]/20 backdrop-blur-sm" @click="open = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-7 max-w-sm w-full mx-4 z-10"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <h3 style="font-family:'Source Serif 4',Georgia,serif;font-size:16px;font-weight:600;color:#001429;margin-bottom:8px"
                    x-text="title"></h3>
                <p style="font-size:13px;color:#64748B;margin-bottom:24px;line-height:1.6" x-text="message"></p>

                <div class="flex gap-3 justify-end">
                    <button @click="open = false" class="btn-action btn-muted">Annuler</button>
                    <button @click="confirm()" class="btn-action btn-navy">Confirmer</button>
                </div>

                <form x-ref="confirmForm" :action="action" method="POST" style="display:none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>