<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la Structure de Recherche
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('structures.update', $structure->cd_sr) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">
                                Code SR
                            </label>
                            <input type="text"
                                   value="{{ $structure->cd_sr }}"
                                   class="w-full border border-gray-200 rounded px-3 py-2 bg-gray-100"
                                   disabled>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                Libellé <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="libelle_sr"
                                   value="{{ old('libelle_sr', $structure->libelle_sr) }}"
                                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500"
                                   required>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit"
                                    class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-2 px-6 rounded">
                                Mettre à jour
                            </button>
                            <a href="{{ route('structures.index') }}"
                               class="bg-gray-400 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">
                                Annuler
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>