<x-app-layout>
    <x-slot name="header">
        Tableau de bord
    </x-slot>

    <div class="p-6">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">

            <div class="rounded-lg p-6 text-white" style="background-color: #001429; border: 1px solid #0a3a6b;">
                <div class="text-4xl font-bold">{{ $stats['theses'] }}</div>
                <div class="mt-2 text-sm font-semibold uppercase tracking-wider" style="opacity: 0.75;">Thèses de doctorat</div>
            </div>

            <div class="rounded-lg p-6 text-white" style="background-color: #0a2540; border: 1px solid #0a3a6b;">
                <div class="text-4xl font-bold">{{ $stats['utilisateurs'] }}</div>
                <div class="mt-2 text-sm font-semibold uppercase tracking-wider" style="opacity: 0.75;">Utilisateurs</div>
            </div>

            <div class="rounded-lg p-6 text-white" style="background-color: #1d4ed8;">
                <div class="text-4xl font-bold">{{ $stats['demandes'] }}</div>
                <div class="mt-2 text-sm font-semibold uppercase tracking-wider" style="opacity: 0.75;">Demandes Rapporteurs</div>
            </div>

            <div class="rounded-lg p-6 text-white" style="background-color: #001429; border: 1px solid #0a3a6b;">
                <div class="text-4xl font-bold">{{ $stats['structures'] }}</div>
                <div class="mt-2 text-sm font-semibold uppercase tracking-wider" style="opacity: 0.75;">Structures de Recherche</div>
            </div>

            <div class="rounded-lg p-6 text-white" style="background-color: #0a2540; border: 1px solid #0a3a6b;">
                <div class="text-4xl font-bold">{{ $stats['formations'] }}</div>
                <div class="mt-2 text-sm font-semibold uppercase tracking-wider" style="opacity: 0.75;">Formations Doctorales</div>
            </div>

        </div>
    </div>
</x-app-layout>