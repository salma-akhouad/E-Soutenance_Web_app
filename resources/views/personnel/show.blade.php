<x-app-layout>
    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('personnels.index') }}" class="hover:text-[#001429] transition-colors">Personnels</a>
        &rsaquo; <span class="font-semibold text-[#001429]">{{ $personnel->lib_nom_per }}</span>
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
            method: 'DELETE',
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
                <h1 style="font-family:'Source Serif 4',Georgia,serif;font-size:22px;font-weight:600;color:#001429;line-height:1.4;margin:0">
                    {{ $personnel->civilite_per }} {{ $personnel->lib_pren_per }} {{ $personnel->lib_nom_per }}
                </h1>
                <p class="text-[12px] text-gray-400 mt-1">{{ $personnel->mail_per }}</p>
            </div>
            <div style="flex-shrink:0;text-align:right;padding-top:2px">
                @if($personnel->validee_per)
                    <span style="font-size:11.5px;font-weight:700;background:#F0FDF4;color:#15803D;border:1.5px solid #86EFAC;padding:4px 12px;border-radius:7px">
                        Validé
                    </span>
                @else
                    <span style="font-size:11.5px;font-weight:700;background:#FFFBEB;color:#92400E;border:1.5px solid #FCD34D;padding:4px 12px;border-radius:7px">
                        En attente
                    </span>
                @endif
            </div>
        </div>

        {{-- Barre d'actions --}}
        <div class="actions-bar mb-5">
            <a href="{{ route('personnels.edit', $personnel->cd_per) }}" class="btn-action btn-navy">Éditer</a>
            <button class="btn-action btn-red"
                @click="$dispatch('open-modal', {
                    title: 'Supprimer ce personnel',
                    message: 'Confirmez-vous la suppression de {{ $personnel->civilite_per }} {{ $personnel->lib_nom_per }} {{ $personnel->lib_pren_per }} ? Cette action est irréversible.',
                    action: '{{ route('personnels.destroy', $personnel->cd_per) }}'
                })">
                Supprimer
            </button>
        </div>

        {{-- Grille de cartes --}}
        <div class="grid grid-cols-2 gap-5">

            {{-- Identité --}}
            <div class="info-card">
                <div class="card-title">Identité</div>
                <div class="info-row">
                    <div class="info-label">Civilité</div>
                    <div class="info-value">{{ $personnel->civilite_per }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Nom</div>
                    <div class="info-value">{{ $personnel->lib_nom_per }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Prénom</div>
                    <div class="info-value">{{ $personnel->lib_pren_per }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date de naissance</div>
                    <div class="info-value">{{ $personnel->date_nais_per ? \Carbon\Carbon::parse($personnel->date_nais_per)->format('d/m/Y') : '—' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Type</div>
                    <div class="info-value">
                        <span style="font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;
                            {{ $personnel->type_per === 'Interne' ? 'background:#DBEAFE;color:#1E40AF' : 'background:#EDE9FE;color:#5B21B6' }}">
                            {{ $personnel->type_per }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Contact --}}
            <div class="info-card">
                <div class="card-title">Contact</div>
                <div class="info-row">
                    <div class="info-label">Téléphone</div>
                    <div class="info-value">{{ $personnel->tel_per ?? '—' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email personnel</div>
                    <div class="info-value">{{ $personnel->mail_per }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email institutionnel</div>
                    <div class="info-value">{{ $personnel->mail_inst ?? '—' }}</div>
                </div>
            </div>

            {{-- Affectation --}}
            <div class="info-card">
                <div class="card-title">Affectation</div>
                <div class="info-row">
                    <div class="info-label">Organisme</div>
                    <div class="info-value">{{ $personnel->organisme->intitule_org ?? '—' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Grade</div>
                    <div class="info-value">{{ $personnel->grade->intitule_gd ?? '—' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Pays</div>
                    <div class="info-value">{{ $personnel->pays->nom_py ?? '—' }}</div>
                </div>
            </div>

        </div>
            </div>

        </div>

        <div class="mt-4">
            <a href="{{ route('personnels.index') }}"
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
        x-on:open-modal.window="openModal($event.detail.title,$event.detail.message,$event.detail.action,$event.detail.method)"
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        class="fixed inset-0 z-50 flex items-center justify-center"
        style="display:none">

            <div class="absolute inset-0 bg-[#001429]/20 backdrop-blur-sm" @click="open=false"></div>
            <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-7 max-w-sm w-full mx-4 z-10"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">

                <h3 style="font-family:'Source Serif 4',Georgia,serif;font-size:16px;font-weight:600;color:#001429;margin-bottom:8px"
                    x-text="title"></h3>
                <p style="font-size:13px;color:#64748B;margin-bottom:24px;line-height:1.6" x-text="message"></p>

                <div class="flex gap-3 justify-end">
                    <button @click="open=false" class="btn-action btn-muted">Annuler</button>
                    <button @click="confirm()" class="btn-action btn-navy">Confirmer</button>
                </div>

                <form x-ref="confirmForm" :action="action" method="POST" style="display:none">
                    @csrf
                    <input type="hidden" name="_method" :value="method">
                </form>
            </div>
        </div>
</x-app-layout>