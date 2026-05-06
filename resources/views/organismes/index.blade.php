<x-app-layout>
    <x-slot name="header">Organismes</x-slot>

    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-[18px] font-semibold text-[#001429]">Organismes</h1>
            <a href="{{ route('organismes.create') }}"
               class="px-4 py-2 bg-[#001429] text-white text-[13px] rounded-lg hover:bg-[#002a4d] transition-colors">
                + Ajouter
            </a>
        </div>

        <div class="grid grid-cols-3 gap-4">
            @forelse($organismes as $org)
                <div class="bg-white border border-[#E8EDF3] rounded-xl p-5 flex flex-col justify-between min-h-[245px]">

                    <!-- Informations -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-semibold text-blue-500 bg-blue-50 px-2 py-0.5 rounded-full">
                                {{ $org->cd_org }}
                            </span>
                            <span class="text-[11px] text-gray-400">
                                {{ $org->personnels_count ?? 0 }} personnel(s)
                            </span>
                        </div>

                        <h3 class="text-[14px] font-semibold text-[#001429]">{{ $org->abrev_org }}</h3>
                        <p class="text-[12px] text-gray-400 mt-1">{{ $org->intitule_org }}</p>
                        <p class="text-[12px] text-gray-400">{{ $org->ville_org }}</p>
                    </div>

                    <!-- Boutons parfaitement alignés -->
                    <div class="flex items-center gap-6 mt-auto pt-5 border-t border-[#E8EDF3]">
                        
                        <a href="{{ route('organismes.show', $org->cd_org) }}"
                           class="text-[12px] font-medium text-blue-600 hover:text-blue-700 transition-colors">
                            Voir
                        </a>
                        
                        <a href="{{ route('organismes.edit', $org->cd_org) }}"
                           class="text-[12px] font-medium text-amber-600 hover:text-amber-700 transition-colors">
                            Éditer
                        </a>
                        
                        <form action="{{ route('organismes.destroy', $org->cd_org) }}" 
                              method="POST"
                              class="inline-flex"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet organisme ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-[12px] font-medium text-red-600 hover:text-red-700 transition-colors">
                                Supprimer
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="col-span-3 text-center text-gray-400 text-[13px] py-12">
                    Aucun organisme trouvé.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $organismes->links() }}
        </div>

    </div>
</x-app-layout>