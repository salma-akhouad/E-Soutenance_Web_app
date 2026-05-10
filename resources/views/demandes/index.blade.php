<x-app-layout>
    <x-slot name="header">
        Demandes Rapporteurs
    </x-slot>

    <div class="p-6" x-data="{ deleteId: null, showModal: false }">

        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded text-sm font-medium"
                 style="background-color: #dcfce7; color: #166534; border: 1px solid #86efac;">
                {{ session('success') }}
            </div>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h1 style="font-size: 22px; font-weight: 700; color: #0f172a;">Demandes Rapporteurs</h1>
                <p style="font-size: 13px; color: #94a3b8; margin-top: 2px;">Gérer les propositions de rapporteurs</p>
            </div>
            <a href="{{ route('demandes.create') }}"
               style="background-color: #0f172a; color: white; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">
                + Nouvelle demande
            </a>
        </div>

        <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">ID</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Thèse</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Rapporteur</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Date</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Statut</th>
                        <th style="padding: 12px 16px; text-align: right; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($demandes as $demande)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 14px 16px; font-size: 13px; font-weight: 600; color: #0f172a;">
                                <span style="background-color: #f1f5f9; padding: 2px 8px; border-radius: 4px; font-family: monospace;">
                                    {{ $demande->id_dem_rap }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px; font-size: 13px; color: #334155;">
                                {{ $demande->these->cd_ths ?? '—' }}
                            </td>
                            <td style="padding: 14px 16px; font-size: 13px; color: #334155;">
                                {{ $demande->rapporteur->nom_per ?? '—' }}
                            </td>
                            <td style="padding: 14px 16px; font-size: 13px; color: #334155;">
                                {{ $demande->date_dmrap->format('d/m/Y') }}
                            </td>
                            <td style="padding: 14px 16px;">
                                @php
                                    $colors = [
                                        'envoye'      => ['bg' => '#dbeafe', 'text' => '#1d4ed8'],
                                        'recu'        => ['bg' => '#fef9c3', 'text' => '#854d0e'],
                                        'favorable'   => ['bg' => '#dcfce7', 'text' => '#166534'],
                                        'defavorable' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
                                    ];
                                    $c = $colors[$demande->statut] ?? ['bg' => '#f1f5f9', 'text' => '#64748b'];
                                @endphp
                                <span style="background-color: {{ $c['bg'] }}; color: {{ $c['text'] }}; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                    {{ ucfirst($demande->statut) }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px; text-align: right;">
                                <a href="{{ route('demandes.edit', $demande->id_dem_rap) }}"
                                   style="font-size: 12px; color: #3b82f6; margin-right: 12px; text-decoration: none; font-weight: 500;">
                                    Éditer
                                </a>
                                <button @click="deleteId = {{ $demande->id_dem_rap }}; showModal = true"
                                        style="font-size: 12px; color: #ef4444; background: none; border: none; cursor: pointer; font-weight: 500;">
                                    Supprimer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 40px; text-align: center; color: #94a3b8; font-size: 13px;">
                                Aucune demande enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Modale suppression --}}
        <div x-show="showModal"
             style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border-radius: 10px; padding: 24px; width: 380px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Confirmer la suppression</h3>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Voulez-vous vraiment supprimer cette demande ?</p>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button @click="showModal = false"
                            style="padding: 8px 16px; border-radius: 6px; font-size: 13px; border: 1px solid #e2e8f0; color: #64748b; cursor: pointer; background: white;">
                        Annuler
                    </button>
                    <form :action="'/demandes/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="padding: 8px 16px; border-radius: 6px; font-size: 13px; background-color: #ef4444; color: white; border: none; cursor: pointer;">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout><x-app-layout>
    <x-slot name="header">
        Demandes Rapporteurs
    </x-slot>

    <div class="p-6" x-data="{ deleteId: null, showModal: false }">

        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded text-sm font-medium"
                 style="background-color: #dcfce7; color: #166534; border: 1px solid #86efac;">
                {{ session('success') }}
            </div>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h1 style="font-size: 22px; font-weight: 700; color: #0f172a;">Demandes Rapporteurs</h1>
                <p style="font-size: 13px; color: #94a3b8; margin-top: 2px;">Gérer les propositions de rapporteurs</p>
            </div>
            <a href="{{ route('demandes.create') }}"
               style="background-color: #0f172a; color: white; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">
                + Nouvelle demande
            </a>
        </div>

        <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">ID</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Thèse</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Rapporteur</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Date</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Statut</th>
                        <th style="padding: 12px 16px; text-align: right; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($demandes as $demande)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 14px 16px; font-size: 13px; font-weight: 600; color: #0f172a;">
                                <span style="background-color: #f1f5f9; padding: 2px 8px; border-radius: 4px; font-family: monospace;">
                                    {{ $demande->id_dem_rap }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px; font-size: 13px; color: #334155;">
                                {{ $demande->these->cd_ths ?? '—' }}
                            </td>
                            <td style="padding: 14px 16px; font-size: 13px; color: #334155;">
                                {{ $demande->rapporteur->nom_per ?? '—' }}
                            </td>
                            <td style="padding: 14px 16px; font-size: 13px; color: #334155;">
                                {{ $demande->date_dmrap->format('d/m/Y') }}
                            </td>
                            <td style="padding: 14px 16px;">
                                @php
                                    $colors = [
                                        'envoye'      => ['bg' => '#dbeafe', 'text' => '#1d4ed8'],
                                        'recu'        => ['bg' => '#fef9c3', 'text' => '#854d0e'],
                                        'favorable'   => ['bg' => '#dcfce7', 'text' => '#166534'],
                                        'defavorable' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
                                    ];
                                    $c = $colors[$demande->statut] ?? ['bg' => '#f1f5f9', 'text' => '#64748b'];
                                @endphp
                                <span style="background-color: {{ $c['bg'] }}; color: {{ $c['text'] }}; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                    {{ ucfirst($demande->statut) }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px; text-align: right;">
                                <a href="{{ route('demandes.edit', $demande->id_dem_rap) }}"
                                   style="font-size: 12px; color: #3b82f6; margin-right: 12px; text-decoration: none; font-weight: 500;">
                                    Éditer
                                </a>
                                <button @click="deleteId = {{ $demande->id_dem_rap }}; showModal = true"
                                        style="font-size: 12px; color: #ef4444; background: none; border: none; cursor: pointer; font-weight: 500;">
                                    Supprimer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 40px; text-align: center; color: #94a3b8; font-size: 13px;">
                                Aucune demande enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Modale suppression --}}
        <div x-show="showModal"
             style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border-radius: 10px; padding: 24px; width: 380px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Confirmer la suppression</h3>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Voulez-vous vraiment supprimer cette demande ?</p>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button @click="showModal = false"
                            style="padding: 8px 16px; border-radius: 6px; font-size: 13px; border: 1px solid #e2e8f0; color: #64748b; cursor: pointer; background: white;">
                        Annuler
                    </button>
                    <form :action="'/demandes/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="padding: 8px 16px; border-radius: 6px; font-size: 13px; background-color: #ef4444; color: white; border: none; cursor: pointer;">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>