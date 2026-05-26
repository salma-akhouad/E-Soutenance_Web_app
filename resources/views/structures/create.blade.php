<x-app-layout>

    <x-slot name="header">
        Principal &rsaquo;
        <a href="{{ route('structures.index') }}" class="hover:text-[#001429] transition-colors">
            Structures de recherche
        </a>
        &rsaquo; <span class="font-semibold text-[#001429]">Nouvelle structure</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Nouvelle structure de recherche
        </h1>
        <p class="text-[12px] text-gray-400 mt-1">Ajouter un laboratoire ou une unité de recherche</p>
    </div>

    @if($errors->any())
        <div class="mb-5 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg">
            <p class="text-[12px] font-semibold text-red-700 mb-1">Veuillez corriger les erreurs :</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li class="text-[12px] text-red-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('structures.store') }}">
        @csrf

        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Code SR <span class="text-red-400">*</span>
            </label>
            <input type="text" name="cd_sr" value="{{ old('cd_sr') }}"
                   placeholder="ex: LIAD" maxlength="10"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_sr') border-red-300 @enderror"
                   required>
            @error('cd_sr')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">
                Libellé <span class="text-red-400">*</span>
            </label>
            <input type="text" name="libelle_sr" value="{{ old('libelle_sr') }}"
                   placeholder="ex: Laboratoire Informatique et Applications"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('libelle_sr') border-red-300 @enderror"
                   required>
            @error('libelle_sr')
                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[12px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Enregistrer
            </button>
            <a href="{{ route('structures.index') }}"
               class="text-[12px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>
    </form>

</x-app-layout>
