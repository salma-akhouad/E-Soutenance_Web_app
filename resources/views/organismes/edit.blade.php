<x-app-layout>
<div class="container my-4" style="max-width: 600px;">
    <h2>Éditer Organisme</h2>
 
    <form action="{{ route('organismes.update', $organisme->cd_org) }}" method="POST" class="mt-4">
        @csrf
        @method('PUT')
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Code</label>
            <input type="text" class="form-control" value="{{ $organisme->cd_org }}" disabled>
            <small class="text-muted">Le code ne peut pas être modifié</small>
        </div>
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Abréviation *</label>
            <input type="text" name="abrev_org"
                   class="form-control @error('abrev_org') is-invalid @enderror"
                   value="{{ old('abrev_org', $organisme->abrev_org) }}" maxlength="20" required>
            @error('abrev_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Intitulé *</label>
            <input type="text" name="intitule_org"
                   class="form-control @error('intitule_org') is-invalid @enderror"
                   value="{{ old('intitule_org', $organisme->intitule_org) }}" required>
            @error('intitule_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
 
        <div class="mb-3">
            <label class="form-label fw-semibold">Ville *</label>
            <input type="text" name="ville_org"
                   class="form-control @error('ville_org') is-invalid @enderror"
                   value="{{ old('ville_org', $organisme->ville_org) }}" required>
            @error('ville_org')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
 
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Mettre à jour</button>
            <a href="{{ route('organismes.show', $organisme->cd_org) }}" class="btn btn-secondary">Annuler</a>
        </div>
 
    </form>
</div>
</x-app-layout>