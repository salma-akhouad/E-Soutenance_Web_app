<x-app-layout>
<div class="container my-4">
 
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Organismes</h2>
        <a href="{{ route('organismes.create') }}" class="btn btn-primary">+ Ajouter</a>
    </div>
 
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
 
    <div class="row g-3">
        @forelse($organismes as $org)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $org->abrev_org }}</h5>
                        <p class="card-text text-muted small">{{ $org->intitule_org }}</p>
                        <p class="card-text">
                            <small class="text-muted">Ville: {{ $org->ville_org }}</small><br>
                            <span class="badge bg-secondary">{{ $org->personnels_count }} personnel(s)</span>
                        </p>
                    </div>
                    <div class="card-footer d-flex gap-2">
                        <a href="{{ route('organismes.show', $org->cd_org) }}" class="btn btn-sm btn-outline-info">Voir</a>
                        <a href="{{ route('organismes.edit', $org->cd_org) }}" class="btn btn-sm btn-outline-warning">Éditer</a>
                        <form action="{{ route('organismes.destroy', $org->cd_org) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Supprimer?')">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">Aucun organisme trouvé.</p>
            </div>
        @endforelse
    </div>
 
    <div class="d-flex justify-content-center mt-4">
        {{ $organismes->links() }}
    </div>
 
</div>
</x-app-layout>
 