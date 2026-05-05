<x-app-layout>
<div class="container my-4" style="max-width: 600px;">
    <h2>Ajouter un Organisme</h2>
 
    <form action="{{ route('organismes.store') }}" method="POST" class="mt-4">
        @csrf
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Code * <small class="text-muted">(ex: FSTM, ENSEM...)</small></label>
            <input type="text" name="cd_org"
                   class="form-control @error('cd_org') is-invalid @enderror"
                   value="{{ old('cd_org') }}" maxlength="20" required>
            @error('cd_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Abréviation * <small class="text-muted">(ex: FSTM)</small></label>
            <input type="text" name="abrev_org"
                   class="form-control @error('abrev_org') is-invalid @enderror"
                   value="{{ old('abrev_org') }}" maxlength="20" required>
            @error('abrev_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Intitulé *</label>
            <input type="text" name="intitule_org"
                   class="form-control @error('intitule_org') is-invalid @enderror"
                   value="{{ old('intitule_org') }}"
                   placeholder="Faculté des Sciences et Techniques..." required>
            @error('intitule_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Ville *</label>
            <input type="text" name="ville_org"
                   class="form-control @error('ville_org') is-invalid @enderror"
                   value="{{ old('ville_org') }}" required>
            @error('ville_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
 
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Créer</button>
            <a href="{{ route('organismes.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
 
    </form>
</div>
</x-app-layout>