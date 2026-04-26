<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo;
        <a href="{{ route('roles-jury.index') }}"
           class="hover:text-[#001429] transition-colors">Rôles du jury</a>
        &rsaquo; <span class="font-semibold text-[#001429]">Nouveau rôle</span>
    </x-slot>

    {{-- Page title --}}
    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Nouveau rôle jury
        </h1>
        <p class="text-[13px] text-gray-400 mt-1">
            Ajouter un nouveau rôle pouvant être attribué aux membres du jury
        </p>
    </div>

    {{-- Form --}}
    <form action="{{ route('roles-jury.store') }}" method="POST" class="max-w-2xl">
        @csrf

        {{-- Code --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Code <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="cd_roj"
                   value="{{ old('cd_roj') }}"
                   placeholder="ex: PRES, RAPP, EXAM..."
                   maxlength="10"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_roj') border-red-300 @enderror">
            @error('cd_roj')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
            <p class="text-[12px] text-gray-400 mt-1">Maximum 10 caractères. Sera converti en majuscules automatiquement.</p>
        </div>

        {{-- Libellé français --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Libellé (français) <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="lib_roj"
                   value="{{ old('lib_roj') }}"
                   placeholder="ex: Président, Rapporteur..."
                   maxlength="100"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('lib_roj') border-red-300 @enderror">
            @error('lib_roj')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Abréviation --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Abréviation
            </label>
            <input type="text"
                   name="lic_roj"
                   value="{{ old('lic_roj') }}"
                   placeholder="ex: Prés., Rapp., Exam..."
                   maxlength="20"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('lic_roj') border-red-300 @enderror">
            @error('lic_roj')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Arabic label --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Libellé arabe
            </label>
            <input type="text"
                   name="lib_roj_arb"
                   value="{{ old('lib_roj_arb') }}"
                   placeholder="ex: رئيس، مقرر..."
                   dir="rtl"
                   maxlength="100"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
        </div>

        {{-- Arabic abbreviation --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Abréviation arabe
            </label>
            <input type="text"
                   name="lic_roj_arb"
                   value="{{ old('lic_roj_arb') }}"
                   dir="rtl"
                   maxlength="20"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
        </div>

        {{-- Active toggle --}}
        <div class="mb-7 flex items-center gap-3">
            <input type="checkbox"
                   name="tem_en_sve_roj"
                   id="tem_en_sve_roj"
                   checked
                   class="w-4 h-4 accent-[#001429] cursor-pointer">
            <label for="tem_en_sve_roj" class="text-[14px] text-gray-700 cursor-pointer">
                Rôle actif
            </label>
            <span class="text-[11px] text-gray-400">(peut être attribué aux membres du jury)</span>
        </div>

        {{-- Divider --}}
        <div class="border-t border-gray-100 mb-5"></div>

        {{-- Buttons --}}
        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Créer le rôle
            </button>
            <a href="{{ route('roles-jury.index') }}"
               class="text-[13px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>
