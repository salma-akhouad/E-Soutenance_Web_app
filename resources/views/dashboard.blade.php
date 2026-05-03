<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #1a3a6b;">
            Tableau de bord — E-Soutenance FSTM
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6 pb-2" style="border-bottom: 3px solid #1a3a6b;">
                <h3 class="text-lg font-semibold" style="color: #1a3a6b;">
                    Vue générale du système
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="rounded shadow p-6 text-white" style="background-color: #1a3a6b;">
                    <div class="text-5xl font-bold">{{ $stats['theses'] }}</div>
                    <div class="mt-3 text-lg font-semibold">Thèses de doctorat</div>
                </div>

                <div class="rounded shadow p-6 text-white" style="background-color: #2e6da4;">
                    <div class="text-5xl font-bold">{{ $stats['utilisateurs'] }}</div>
                    <div class="mt-3 text-lg font-semibold">Utilisateurs</div>
                </div>

                <div class="rounded shadow p-6 text-white" style="background-color: #3a87c8;">
                    <div class="text-5xl font-bold">{{ $stats['demandes'] }}</div>
                    <div class="mt-3 text-lg font-semibold">Demandes Rapporteurs</div>
                </div>

                <div class="rounded shadow p-6 text-white" style="background-color: #1a3a6b;">
                    <div class="text-5xl font-bold">{{ $stats['structures'] }}</div>
                    <div class="mt-3 text-lg font-semibold">Structures de Recherche</div>
                </div>

                <div class="rounded shadow p-6 text-white" style="background-color: #2e6da4;">
                    <div class="text-5xl font-bold">{{ $stats['formations'] }}</div>
                    <div class="mt-3 text-lg font-semibold">Formations Doctorales</div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>