<x-app-layout>
    <x-slot name="header">Personnels / Éditer</x-slot>

    <div class="max-w-4xl mx-auto">
        <h1 class="text-[18px] font-semibold text-[#001429] mb-6">Éditer Personnel</h1>

        <div class="bg-white border border-[#E8EDF3] rounded-xl p-6">
            <form action="{{ route('personnels.update', $personnel->cd_per) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-12 gap-4">

                    <div class="col-span-3">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Civilité *</label>
                        <select name="civilite_per" required
                                class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('civilite_per') border-red-400 @enderror">
                            <option value="M."  @selected($personnel->civilite_per=='M.')>M.</option>
                            <option value="Mme" @selected($personnel->civilite_per=='Mme')>Mme</option>
                            <option value="Dr." @selected($personnel->civilite_per=='Dr.')>Dr.</option>
                            <option value="Pr." @selected($personnel->civilite_per=='Pr.')>Pr.</option>
                        </select>
                        @error('civilite_per')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-4">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nom *</label>
                        <input type="text" name="lib_nom_per"
                               value="{{ old('lib_nom_per', $personnel->lib_nom_per) }}" required
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('lib_nom_per') border-red-400 @enderror">
                        @error('lib_nom_per')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-5">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Prénom *</label>
                        <input type="text" name="lib_pren_per"
                               value="{{ old('lib_pren_per', $personnel->lib_pren_per) }}" required
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('lib_pren_per') border-red-400 @enderror">
                        @error('lib_pren_per')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-4">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Date de Naissance *</label>
                        <input type="date" name="date_nais_per"
                               value="{{ old('date_nais_per', $personnel->date_nais_per?->format('Y-m-d')) }}" required
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('date_nais_per') border-red-400 @enderror">
                        @error('date_nais_per')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-4">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Téléphone *</label>
                        <input type="tel" name="tel_per"
                               value="{{ old('tel_per', $personnel->tel_per) }}" required
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('tel_per') border-red-400 @enderror">
                        @error('tel_per')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-4">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Type *</label>
                        <select name="type_per" required
                                class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('type_per') border-red-400 @enderror">
                            <option value="Interne" @selected($personnel->type_per=='Interne')>Interne</option>
                            <option value="Externe" @selected($personnel->type_per=='Externe')>Externe</option>
                        </select>
                        @error('type_per')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-6">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Email Personnel *</label>
                        <input type="email" name="mail_per"
                               value="{{ old('mail_per', $personnel->mail_per) }}" required
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('mail_per') border-red-400 @enderror">
                        @error('mail_per')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-6">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Email Institutionnel</label>
                        <input type="email" name="mail_inst"
                               value="{{ old('mail_inst', $personnel->mail_inst) }}"
                               class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400">
                    </div>

                    <div class="col-span-4">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Organisme *</label>
                        <select name="cd_org" required
                                class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400 @error('cd_org') border-red-400 @enderror">
                            @foreach($organismes as $org)
                                <option value="{{ $org->cd_org }}" @selected($personnel->cd_org==$org->cd_org)>
                                    {{ $org->intitule_org }}
                                </option>
                            @endforeach
                        </select>
                        @error('cd_org')<p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="col-span-4">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Grade</label>
                        <select name="cd_gd"
                                class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400">
                            <option value="">-- Aucun --</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->cd_gd }}" @selected($personnel->cd_gd==$grade->cd_gd)>
                                    {{ $grade->intitule_gd }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-4">
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Pays</label>
                        <select name="cd_py"
                                class="w-full text-[13px] border border-[#E8EDF3] rounded-lg px-3 py-2 focus:outline-none focus:border-blue-400">
                            <option value="">-- Aucun --</option>
                            @foreach($pays as $pay)
                                <option value="{{ $pay->cd_py }}" @selected($personnel->cd_py==$pay->cd_py)>
                                    {{ $pay->nom_py }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex gap-3 mt-6 pt-4 border-t border-[#E8EDF3]">
                    <button type="submit"
                            class="px-5 py-2 bg-[#001429] text-white text-[13px] rounded-lg hover:bg-[#002a4d] transition-colors">
                        Mettre à jour
                    </button>
                    <a href="{{ route('personnels.show', $personnel->cd_per) }}"
                       class="px-5 py-2 bg-gray-100 text-gray-600 text-[13px] rounded-lg hover:bg-gray-200 transition-colors">
                        Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>