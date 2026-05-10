<x-app-layout>
    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('organismes.index') }}" class="hover:text-[#001429] transition-colors">Organismes</a>
        &rsaquo; <span class="font-semibold text-[#001429]">{{ $organisme->cd_org }}</span>
    </x-slot>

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
        .btn-red { background: #fff; color: #B91C1C; border-color: #FECACA; }
        .btn-red:hover { background: #FFF5F5; box-shadow: 0 4px 14px rgba(185,28,28,0.12); transform: translateY(-1px); }
        .info-card {
            background: #fff; border: 1px solid #E8EDF3;
            border-radius: 14px; padding: 24px;
            transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
        }
        .info-card:hover { box-shadow: 0 6px 24px rgba(0,20,41,0.07); border-color: #C7D7F0; transform: translateY(-2px); }
        .card-title {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 13px; font-weight: 700; color: #324B6B;
            padding-left: 10px; border-left: 3px solid #265D97;
            margin-bottom: 20px; letter-spacing: 0.5px; text-transform: uppercase;
        }
        .info-label { font-size: 10px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 4px; }
        .info-value { font-size: 13.5px; color: #1E293B; font-weight: 500; }
        .info-row { margin-bottom: 16px; }
        .info-row:last-child { margin-bottom: 0; }
        .actions-bar {
            background: #fff; border: 1px solid #E8EDF3;
            border-radius: 12px; padding: 12px 18px;
            display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
        }
    </style>

    <div x-data="{
            open: false,
            title: '',
            message: '',
            action: '',
            openModal(title, message, action) {
                this.title = title; this.message = message; this.action = action; this.open = true;
            },
            confirm() { this.$refs.confirmForm.submit(); }
        }"
        x-on:open-modal.window="openModal($event.detail.title, $event.detail.message, $event.detail.action)">

        @if(session('success'))
            <div class="mb-5 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[12px] text-green-700">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- En-tête --}}
        <div class="flex items-start justify-between gap-6 mb-4">
            <div>
                <div style="margin-bottom:8px">
                    <span style="font-family:monospace;font-size:13px;font-weight:700;color:#324B6B;background:#F1F5F9;border:1.5px solid #88AFD5;padding:3px 10px;border-radius:5px;letter-spacing:0.5px">
                        {{ $organisme->cd_org }}
                    </span>
                </div>
                <h1 style="font-family:'Source Serif 4',Georgia,serif;font-size:22px;font-weight:600;color:#001429;line-height:1.4;margin:0">
                    {{ $organisme->intitule_org }}
                </h1>
                @if($organisme->ville_org)
                    <p class="text-[12px] text-gray-400 mt-1">{{ $organisme->ville_org }}</p>
                @endif
            </div>
        </div>

        {{-- Barre d'actions --}}
        <div class="actions-bar mb-5">
            <a href="{{ route('organismes.edit', $organisme->cd_org) }}" class="btn-action btn-navy">Éditer</a>
            @if($organisme->personnels->count() === 0)
            <button class="btn-action btn-red"
                @click="$dispatch('open-modal', {
                    title: 'Supprimer cet organisme',
                    message: 'Confirmez-vous la suppression de {{ $organisme->abrev_org }} ({{ $organisme->intitule_org }}) ? Cette action est irréversible.',
                    action: '{{ route('organismes.destroy', $organisme->cd_org) }}'
                })">
                Supprimer
            </button>
            @endif
        </div>

        {{-- Carte infos --}}
        <div class="info-card" style="max-width:600px">
            <div class="card-title">Informations</div>
            <div class="info-row">
                <div class="info-label">Code</div>
                <div class="info-value" style="font-family:monospace">{{ $organisme->cd_org }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Abréviation</div>
                <div class="info-value">{{ $organisme->abrev_org ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Intitulé</div>
                <div class="info-value">{{ $organisme->intitule_org }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Ville</div>
                <div class="info-value">{{ $organisme->ville_org ?? '—' }}</div>
            </div>
        </div>

        {{-- Liste personnels --}}
        <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden mt-8">
            <div class="px-5 py-4 border-b border-[#E8EDF3] flex items-center justify-between">
                <h2 class="text-[14px] font-semibold text-[#001429]">
                    Personnels
                </h2>
                <span class="text-[12px] text-gray-400">
                    {{ $organisme->personnels->count() }} membre(s)
                </span>
            </div>

            @if($organisme->personnels->count() > 0)
                <table class="w-full text-[13px]">
                    <thead>
                        <tr class="border-b border-[#E8EDF3] bg-[#F8FAFB]">
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Nom Complet</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Type</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8EDF3]">
                        @foreach($organisme->personnels as $p)
                            <tr class="hover:bg-[#F8FAFB] transition-colors">
                                <td class="px-4 py-3 font-medium text-[#001429]">
                                    {{ $p->civilite_per }} {{ $p->lib_pren_per }} {{ $p->lib_nom_per }}
                                </td>
                                <td class="px-4 py-3 text-gray-500">{{ $p->mail_per }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                        {{ $p->type_per === 'Interne' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                                        {{ $p->type_per }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($p->validee_per)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-green-50 text-green-600">Validé</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-600">En attente</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('personnels.show', $p->cd_per) }}"
                                       class="text-[12px] text-blue-500 hover:text-blue-700">Voir</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-5 py-10 text-center text-gray-400 text-[13px]">
                    Aucun personnel dans cet organisme.
                </div>
            @endif
        </div>

        <div class="mt-4">
            <a href="{{ route('organismes.index') }}"
               class="text-[13px] text-gray-400 hover:text-[#001429] transition-colors">
                ← Retour à la liste
            </a>
        </div>

        {{-- Modal identique à Salma --}}
        <div x-data="{
        open: false,
        title: '',
        message: '',
        action: '',
        method: 'POST',
        openModal(title, message, action, method = 'POST') {
            this.title = title;
            this.message = message;
            this.action = action;
            this.method = method;
            this.open = true;
        },
        confirm() { this.$refs.confirmForm.submit(); }
    }"
    x-on:open-modal.window="openModal($event.detail.title, $event.detail.message, $event.detail.action, $event.detail.method)"
    x-show="open" 
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    x-cloak
    style="display:none"
>
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0 bg-[#001429]/40 backdrop-blur-md" 
        @click="open = false"
    ></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative bg-white rounded-[32px] shadow-2xl p-12 w-full max-w-[460px] z-10 flex flex-col items-center text-center"
    >
        <h3 class="text-[22px] font-bold text-[#001429] mb-4" 
            style="font-family: 'Source Serif 4', Georgia, serif;"
            x-text="title">
        </h3>

        <p class="text-[14px] text-gray-500 leading-relaxed mb-10 max-w-[300px]" 
           x-text="message">
        </p>

        <div class="flex items-center justify-center gap-4 w-full">
            <button @click="open = false" 
                    class="min-w-[130px] px-6 py-3 bg-[#F8FAFB] text-[#001429] text-[14px] font-bold rounded-2xl hover:bg-gray-100 transition-all">
                Annuler
            </button>
            
            <button @click="confirm()" 
                    class="min-w-[130px] px-6 py-3 bg-[#001429] text-white text-[14px] font-bold rounded-2xl hover:bg-[#002a4d] transition-all shadow-lg shadow-blue-900/20">
                Confirmer
            </button>
        </div>

        <form x-ref="confirmForm" :action="action" method="POST" style="display:none">
            @csrf
            <input type="hidden" name="_method" :value="method">
        </form>
    </div>
</div>
    </div>
