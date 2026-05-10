<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo;
        <a href="{{ route('roles.index') }}"
           class="hover:text-[#001429] transition-colors">Rôles</a>
        &rsaquo; <span class="font-semibold text-[#001429]">Modifier {{ $role->lib_role }}</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Modifier le rôle
        </h1>
        <p class="text-[13px] text-gray-400 mt-1">
            Modifier les informations du rôle {{ $role->lib_role }}
        </p>
    </div>

    <form action="{{ route('roles.update', $role->cd_role) }}" method="POST" class="max-w-2xl">
        @csrf
        @method('PUT')

        {{-- Code — non modifiable --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Code
            </label>
            <input type="text"
                   value="{{ $role->cd_role }}"
                   disabled
                   class="w-full border border-gray-100 rounded-lg px-3 py-2 text-[14px] text-gray-400 bg-gray-50 cursor-not-allowed">
            <p class="text-[12px] text-gray-400 mt-1">Le code ne peut pas être modifié.</p>
        </div>

        {{-- Libellé --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Libellé <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="lib_role"
                   value="{{ old('lib_role', $role->lib_role) }}"
                   maxlength="100"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('lib_role') border-red-300 @enderror">
            @error('lib_role')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Privilèges --}}
        <div class="mb-7">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Privilèges
            </label>
            <input type="text"
                   name="privilege_role"
                   value="{{ old('privilege_role', $role->privilege_role) }}"
                   maxlength="255"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
        </div>

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Enregistrer
            </button>
            <a href="{{ route('roles.index') }}"
               class="text-[13px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>