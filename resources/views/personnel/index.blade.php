<x-app-layout>
<div class="container my-4">
 
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des Personnels</h2>
        <a href="{{ route('personnels.create') }}" class="btn btn-primary">+ Ajouter</a>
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
 
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom Complet</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Organisme</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($personnels as $p)
                    <tr>
                        <td>{{ $p->cd_per }}</td>
                        <td>{{ $p->civilite_per }} {{ $p->lib_pren_per }} {{ $p->ubi_nom_per }}</td>
                        <td>{{ $p->mail_per }}</td>
                        <td><span class="badge bg-info">{{ $p->type_per }}</span></td>
                        <td>{{ $p->organisme->abrev_org ?? 'N/A' }}</td>
                        <td>
                            @if($p->validee_per)
                                <span class="badge bg-success">Validé</span>
                            @else
                                <span class="badge bg-warning text-dark">En attente</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('personnels.show', $p->cd_per) }}" class="btn btn-sm btn-outline-info">Voir</a>
                            <a href="{{ route('personnels.edit', $p->cd_per) }}" class="btn btn-sm btn-outline-warning">Éditer</a>
                            <form action="{{ route('personnels.destroy', $p->cd_per) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Supprimer ce personnel?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucun personnel trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
 
    <div class="d-flex justify-content-center mt-3">
        {{ $personnels->links() }}
    </div>
 
</div>
</x-app-layout>