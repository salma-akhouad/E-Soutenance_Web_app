<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo;
        <a href="{{ route('roles-jury.index') }}"
           class="hover:text-[#001429] transition-colors">Rôles du jury</a>
        &rsaquo; <span class="font-semibold text-[#001429]">Modifier un rôle</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Modifier le rôle
        </h1>
        <p class="text-[13px] text-gray-400 mt-1">
            Modification du rôle
            <span class="font-mono font-bold text-[#001429] bg-blue-50 px-1.5 py-0.5 rounded text-[12px]">
                {{ $rolesJury->cd_roj }}
            </span>
        </p>
    </div>

    <form action="{{ route('roles-jury.update', $rolesJury->cd_roj) }}" method="POST" class="max-w-2xl">
        @csrf
        @method('PUT')

        {{-- Code — read only, cannot change --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Code
            </label>
            <div class="w-full border border-gray-100 rounded-lg px-3 py-2 text-[13px] bg-gray-50 text-gray-400 font-mono font-bold">
                {{ $rolesJury->cd_roj }}
            </div>
            <p class="text-[11px] text-gray-400 mt-1">Le code ne peut pas être modifié après création.</p>
        </div>

        {{-- Libellé français --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Libellé (français) <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="lib_roj"
                   value="{{ old('lib_roj', $rolesJury->lib_roj) }}"
                   maxlength="100"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('lib_roj') border-red-300 @enderror">
            @error('lib_roj')
                <p class="text-[12px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Abréviation --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Abréviation
            </label>
            <input type="text"
                   name="lic_roj"
                   value="{{ old('lic_roj', $rolesJury->lic_roj) }}"
                   maxlength="20"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('lic_roj') border-red-300 @enderror">
            @error('lic_roj')
                <p class="text-[12px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Libellé arabe --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Libellé arabe
            </label>
            <input type="text"
                   name="lib_roj_arb"
                   value="{{ old('lib_roj_arb', $rolesJury->lib_roj_arb) }}"
                   dir="rtl"
                   maxlength="100"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
        </div>

        {{-- Abréviation arabe --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Abréviation arabe
            </label>
            <input type="text"
                   name="lic_roj_arb"
                   value="{{ old('lic_roj_arb', $rolesJury->lic_roj_arb) }}"
                   dir="rtl"
                   maxlength="20"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[13px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
        </div>

        {{-- Active toggle --}}
        <div class="mb-7 flex items-center gap-3">
            <input type="checkbox"
                   name="tem_en_sve_roj"
                   id="tem_en_sve_roj"
                   {{ $rolesJury->tem_en_sve_roj ? 'checked' : '' }}
                   class="w-4 h-4 accent-[#001429] cursor-pointer">
            <label for="tem_en_sve_roj" class="text-[13px] text-gray-700 cursor-pointer">
                Rôle actif
            </label>
        </div>

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Enregistrer les modifications
            </button>
            <a href="{{ route('roles-jury.index') }}"
               class="text-[13px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>
