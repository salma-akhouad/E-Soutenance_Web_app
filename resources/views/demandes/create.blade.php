<x-app-layout>
    <x-slot name="header">
        Nouvelle Demande Rapporteur
    </x-slot>

    <div class="p-6">
        <div style="max-width: 600px;">

            <div style="font-size: 12px; color: #94a3b8; margin-bottom: 20px;">
                <a href="{{ route('demandes.index') }}" style="color: #64748b; text-decoration: none;">Demandes</a>
                <span style="margin: 0 6px;">›</span>
                <span>Nouvelle</span>
            </div>

            <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; padding: 24px;">

                <h2 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 20px;">
                    Nouvelle demande rapporteur
                </h2>

                @if($errors->any())
                    <div style="background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; padding: 12px; margin-bottom: 16px;">
                        <ul style="margin: 0; padding-left: 16px; font-size: 13px; color: #dc2626;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('demandes.store') }}">
                    @csrf

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Thèse <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="cd_ths"
                                style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;"
                                required>
                            <option value="">-- Choisir une thèse --</option>
                            @foreach($theses as $these)
                                <option value="{{ $these->cd_ths }}" {{ old('cd_ths') == $these->cd_ths ? 'selected' : '' }}>
                                    {{ $these->cd_ths }} — {{ Str::limit($these->sjt_ths, 50) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Code Apogée <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text"
                               name="cd_apoges"
                               value="{{ old('cd_apoges') }}"
                               placeholder="ex: 12345678"
                               style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;"
                               required>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Rapporteur
                        </label>
                        <select name="cd_per_rapporteur"
                                style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;">
                            <option value="">-- Choisir un rapporteur --</option>
                            @foreach($personnels as $personnel)
                                <option value="{{ $personnel->cd_per }}" {{ old('cd_per_rapporteur') == $personnel->cd_per ? 'selected' : '' }}>
                                    {{ $personnel->prenom_per }} {{ $personnel->nom_per }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Date de demande <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date"
                               name="date_dmrap"
                               value="{{ old('date_dmrap') }}"
                               style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;"
                               required>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Date limite
                        </label>
                        <input type="date"
                               name="date_lim_dmrap"
                               value="{{ old('date_lim_dmrap') }}"
                               style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Statut <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="statut"
                                style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;"
                                required>
                            <option value="envoye" {{ old('statut') == 'envoye' ? 'selected' : '' }}>Envoyé</option>
                            <option value="recu" {{ old('statut') == 'recu' ? 'selected' : '' }}>Reçu</option>
                            <option value="favorable" {{ old('statut') == 'favorable' ? 'selected' : '' }}>Favorable</option>
                            <option value="defavorable" {{ old('statut') == 'defavorable' ? 'selected' : '' }}>Défavorable</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit"
                                style="padding: 9px 20px; background-color: #0f172a; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                            Enregistrer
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