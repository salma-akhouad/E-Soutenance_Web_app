<x-app-layout>
    <x-slot name="header">Organismes / Éditer</x-slot>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-[18px] font-semibold text-[#001429] mb-6">Éditer Organisme</h1>

        <div class="bg-white border border-[#E8EDF3] rounded-xl p-6">
            <form action="{{ route('organismes.update', $organisme->cd_org) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">

                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Code</label>
                        <input type="text" value="{{ $organisme->cd_org }}" disabled
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 bg-gray-50 text-gray-400">
                        <p class="text-[11px] text-gray-400 mt-1">Le code ne peut pas être modifié</p>
                    </div>

                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Abréviation</label>
                        <input type="text" name="abrev_org"
                               value="{{ old('abrev_org', $organisme->abrev_org) }}"
                               maxlength="20"
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429] @error('abrev_org') border-red-400 @enderror">
                        @error('abrev_org')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Intitulé *</label>
                        <input type="text" name="intitule_org"
                               value="{{ old('intitule_org', $organisme->intitule_org) }}"
                               maxlength="200" required
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429] @error('intitule_org') border-red-400 @enderror">
                        @error('intitule_org')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Ville</label>
                        <input type="text" name="ville_org"
                               value="{{ old('ville_org', $organisme->ville_org) }}"
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-[#001429]">
                    </div>

                </div>

                <div class="flex gap-3 mt-6 pt-4 border-t border-[#E8EDF3]">
                    <button type="submit"
                            class="px-5 py-2 bg-[#001429] text-white text-[13px] rounded-lg hover:bg-[#002a4d] transition-colors">
                        Mettre à jour
                    </button>
                    <a href="{{ route('organismes.show', $organisme->cd_org) }}"
                       class="px-5 py-2 bg-gray-100 text-gray-600 text-[13px] rounded-lg hover:bg-gray-200 transition-colors">
                        Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
