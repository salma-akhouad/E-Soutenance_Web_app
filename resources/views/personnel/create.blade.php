<x-app-layout>
<div class="container my-4">
    <h2>Ajouter un Personnel</h2>
 
    <form action="{{ route('personnels.store') }}" method="POST" class="mt-4">
        @csrf
 
        <div class="row g-3">
 
            <div class="col-md-3">
                <label class="form-label fw-semibold">Civilité *</label>
                <select name="civilite_per" class="form-select @error('civilite_per') is-invalid @enderror" required>
                    <option value="">--</option>
                    <option value="M."  @selected(old('civilite_per')=='M.')>M.</option>
                    <option value="Mme" @selected(old('civilite_per')=='Mme')>Mme</option>
                    <option value="Dr." @selected(old('civilite_per')=='Dr.')>Dr.</option>
                    <option value="Pr." @selected(old('civilite_per')=='Pr.')>Pr.</option>
                </select>
                @error('civilite_per')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-4">
                <label class="form-label fw-semibold">Nom *</label>
                <input type="text" name="lib_nom_per"
                       class="form-control @error('lib_nom_per') is-invalid @enderror"
                       value="{{ old('lib_nom_per') }}" required>
                @error('lib_nom_per')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-5">
                <label class="form-label fw-semibold">Prénom *</label>
                <input type="text" name="lib_pren_per"
                       class="form-control @error('lib_pren_per') is-invalid @enderror"
                       value="{{ old('lib_pren_per') }}" required>
                @error('lib_pren_per')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-4">
                <label class="form-label fw-semibold">Date de Naissance *</label>
                <input type="date" name="date_nais_per"
                       class="form-control @error('date_nais_per') is-invalid @enderror"
                       value="{{ old('date_nais_per') }}" required>
                @error('date_nais_per')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-4">
                <label class="form-label fw-semibold">Téléphone *</label>
                <input type="tel" name="tel_per"
                       class="form-control @error('tel_per') is-invalid @enderror"
                       value="{{ old('tel_per') }}" required>
                @error('tel_per')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-4">
                <label class="form-label fw-semibold">Type *</label>
                <select name="type_per" class="form-select @error('type_per') is-invalid @enderror" required>
                    <option value="">-- Sélectionner --</option>
                    <option value="Interne" @selected(old('type_per')=='Interne')>Interne</option>
                    <option value="Externe" @selected(old('type_per')=='Externe')>Externe</option>
                </select>
                @error('type_per')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Personnel *</label>
                <input type="email" name="mail_per"
                       class="form-control @error('mail_per') is-invalid @enderror"
                       value="{{ old('mail_per') }}" required>
                @error('mail_per')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Institutionnel</label>
                <input type="email" name="mail_inst"
                       class="form-control"
                       value="{{ old('mail_inst') }}">
            </div>
 
            <div class="col-md-4">
                <label class="form-label fw-semibold">Organisme *</label>
                <select name="cd_org" class="form-select @error('cd_org') is-invalid @enderror" required>
                    <option value="">-- Sélectionner --</option>
                    @foreach($organismes as $org)
                        <option value="{{ $org->cd_org }}" @selected(old('cd_org')==$org->cd_org)>
                            {{ $org->intitule_org }}
                        </option>
                    @endforeach
                </select>
                @error('cd_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
 
            <div class="col-md-4">
                <label class="form-label fw-semibold">Grade</label>
                <select name="cd_gd" class="form-select">
                    <option value="">-- Aucun --</option>
                    @foreach($grades as $grade)
                        <option value="{{ $grade->cd_gd }}" @selected(old('cd_gd')==$grade->cd_gd)>
                            {{ $grade->intitule_gd }}
                        </option>
                    @endforeach
                </select>
            </div>
 
            <div class="col-md-4">
                <label class="form-label fw-semibold">Pays</label>
                <select name="cd_py" class="form-select">
                    <option value="">-- Aucun --</option>
                    @foreach($pays as $pay)
                        <option value="{{ $pay->cd_py }}" @selected(old('cd_py')==$pay->cd_py)>
                            {{ $pay->nom_py }}
                        </option>
                    @endforeach
                </select>
            </div>
 
        </div>
 
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success">Créer</button>
            <a href="{{ route('personnels.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
 
    </form>
</div>
</x-app-layout>
 
