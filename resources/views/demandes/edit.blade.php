<x-app-layout>
    <x-slot name="header">
        Modifier la Demande Rapporteur
    </x-slot>

    <div class="p-6">
        <div style="max-width: 600px;">

            <div style="font-size: 12px; color: #94a3b8; margin-bottom: 20px;">
                <a href="{{ route('demandes.index') }}" style="color: #64748b; text-decoration: none;">Demandes</a>
                <span style="margin: 0 6px;">›</span>
                <span>Modifier</span>
            </div>

            <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; padding: 24px;">

                <h2 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                    Modifier la demande #{{ $demande->id_dem_rap }}
                </h2>
                <p style="font-size: 12px; color: #94a3b8; margin-bottom: 20px;">
                    Modification de la demande rapporteur
                </p>

                @if($errors->any())
                    <div style="background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; padding: 12px; margin-bottom: 16px;">
                        <ul style="margin: 0; padding-left: 16px; font-size: 13px; color: #dc2626;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('demandes.update', $demande->id_dem_rap) }}">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Thèse
                        </label>
                        <input type="text"
                               value="{{ $demande->cd_ths }}"
                               disabled
                               style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #94a3b8; background-color: #f8fafc; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Rapporteur
                        </label>
                        <select name="cd_per_rapporteur"
                                style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;">
                            <option value="">-- Aucun --</option>
                            @foreach($personnels as $personnel)
                                <option value="{{ $personnel->cd_per }}"
                                    {{ old('cd_per_rapporteur', $demande->cd_per_rapporteur) == $personnel->cd_per ? 'selected' : '' }}>
                                    {{ $personnel->prenom_per }} {{ $personnel->nom_per }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Date limite
                        </label>
                        <input type="date"
                               name="date_lim_dmrap"
                               value="{{ old('date_lim_dmrap', $demande->date_lim_dmrap?->format('Y-m-d')) }}"
                               style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Statut <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="statut"
                                style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;"
                                required>
                            <option value="envoye" {{ old('statut', $demande->statut) == 'envoye' ? 'selected' : '' }}>Envoyé</option>
                            <option value="recu" {{ old('statut', $demande->statut) == 'recu' ? 'selected' : '' }}>Reçu</option>
                            <option value="favorable" {{ old('statut', $demande->statut) == 'favorable' ? 'selected' : '' }}>Favorable</option>
                            <option value="defavorable" {{ old('statut', $demande->statut) == 'defavorable' ? 'selected' : '' }}>Défavorable</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit"
                                style="padding: 9px 20px; background-color: #0f172a; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                            Mettre à jour
                        </button>
                        <a href="{{ route('demandes.index') }}"
                           style="padding: 9px 20px; background-color: #f1f5f9; color: #64748b; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>