<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo;
        <span class="font-semibold text-[#001429]">Créer un compte</span>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-[20px] font-semibold text-gray-900"
            style="font-family:'Source Serif 4',Georgia,serif">
            Créer un compte utilisateur
        </h1>
        <p class="text-[13px] text-gray-400 mt-1">
            Ajouter un nouvel utilisateur dans le système avec son rôle
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="max-w-2xl">
        @csrf

        {{-- Nom --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Nom <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="nom_util"
                   value="{{ old('nom_util') }}"
                   placeholder="ex: Alami"
                   maxlength="100"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('nom_util') border-red-300 @enderror">
            @error('nom_util')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Prénom --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Prénom <span class="text-red-400">*</span>
            </label>
            <input type="text"
                   name="prenom_util"
                   value="{{ old('prenom_util') }}"
                   placeholder="ex: Mohammed"
                   maxlength="100"
class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('prenom_util') border-red-300 @enderror">
            @error('prenom_util')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Email <span class="text-red-400">*</span>
            </label>
            <input type="email"
                   name="email_util"
                   value="{{ old('email_util') }}"
                   placeholder="ex: m.alami@fstm.ma"
                   maxlength="150"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('email_util') border-red-300 @enderror">
            @error('email_util')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Rôle --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Rôle <span class="text-red-400">*</span>
            </label>
            <select name="cd_role"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('cd_role') border-red-300 @enderror">
                <option value="">-- Choisir un rôle --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->cd_role }}" {{ old('cd_role') == $role->cd_role ? 'selected' : '' }}>
                        {{ $role->lib_role }}
                    </option>
                @endforeach
            </select>
            @error('cd_role')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Mot de passe --}}
        <div class="mb-5">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Mot de passe <span class="text-red-400">*</span>
            </label>
            <input type="password"
                   name="mot_de_passe_util"
                   placeholder="Minimum 8 caractères"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors @error('mot_de_passe_util') border-red-300 @enderror">
            @error('mot_de_passe_util')
                <p class="text-[13px] text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirmer mot de passe --}}
        <div class="mb-7">
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                Confirmer le mot de passe <span class="text-red-400">*</span>
            </label>
            <input type="password"
                   name="mot_de_passe_util_confirmation"
                   placeholder="Répéter le mot de passe"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[14px] text-gray-800 focus:outline-none focus:border-[#001429] focus:ring-1 focus:ring-[#001429] transition-colors">
        </div>

        <div class="border-t border-gray-100 mb-5"></div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-5 py-2 rounded-lg transition-colors">
                Créer le compte
            </button>
            <a href="{{ route('roles.index') }}"
               class="text-[13px] font-medium text-gray-500 hover:text-gray-700 border border-gray-200 px-5 py-2 rounded-lg transition-colors">
                Annuler
            </a>
        </div>

    </form>

</x-app-layout>