<x-app-layout>
    <x-slot name="header">
        Modifier la Structure de Recherche
    </x-slot>

    <div class="p-6">
        <div style="max-width: 600px;">

            {{-- Breadcrumb --}}
            <div style="font-size: 12px; color: #94a3b8; margin-bottom: 20px;">
                <a href="{{ route('structures.index') }}" style="color: #64748b; text-decoration: none;">Structures</a>
                <span style="margin: 0 6px;">›</span>
                <span>Modifier</span>
            </div>

            <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; padding: 24px;">

                <h2 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                    Modifier : {{ $structure->cd_sr }}
                </h2>
                <p style="font-size: 12px; color: #94a3b8; margin-bottom: 20px;">
                    Modification de la structure de recherche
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

                <form method="POST" action="{{ route('structures.update', $structure->cd_sr) }}">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Code SR
                        </label>
                        <input type="text"
                               value="{{ $structure->cd_sr }}"
                               disabled
                               style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #94a3b8; background-color: #f8fafc; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Libellé <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text"
                               name="libelle_sr"
                               value="{{ old('libelle_sr', $structure->libelle_sr) }}"
                               style="width: 100%; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #0f172a; box-sizing: border-box;"
                               required>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit"
                                style="padding: 9px 20px; background-color: #0f172a; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                            Mettre à jour
                        </button>
                        <a href="{{ route('structures.index') }}"
                           style="padding: 9px 20px; background-color: #f1f5f9; color: #64748b; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>