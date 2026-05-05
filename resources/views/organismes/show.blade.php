<x-app-layout>
<div class="container my-4">
 
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ $organisme->intitule_org }}</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('organismes.edit', $organisme->cd_org) }}" class="btn btn-warning">Éditer</a>
            @if($organisme->personnels->count() === 0)
                <form action="{{ route('organismes.destroy', $organisme->cd_org) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Supprimer?')">Supprimer</button>
                </form>
            @endif
        </div>
    </div>
 
    <div class="card mb-4">
        <div class="card-body">
            <table class="table table-borderless table-sm">
                <tr><th>Code</th><td>{{ $organisme->cd_org }}</td></tr>
                <tr><th>Abréviation</th><td>{{ $organisme->abrev_org }}</td></tr>
                <tr><th>Intitulé</th><td>{{ $organisme->intitule_org }}</td></tr>
                <tr><th>Ville</th><td>{{ $organisme->ville_org }}</td></tr>
            </table>
        </div>
    </div>
 
    <h4>Personnels ({{ $organisme->personnels->count() }})</h4>
 
    @if($organisme->personnels->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nom Complet</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($organisme->personnels as $p)
                        <tr>
                            <td>{{ $p->civilite_per }} {{ $p->lib_pren_per }} {{ $p->ubi_nom_per }}</td>
                            <td>{{ $p->mail_per }}</td>
                            <td><span class="badge bg-info">{{ $p->type_per }}</span></td>
                            <td>
                                @if($p->validee_per)
                                    <span class="badge bg-success">Validé</span>
                                @else
                                    <span class="badge bg-warning text-dark">En attente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('personnels.show', $p->cd_per) }}" class="btn btn-sm btn-outline-info">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">Aucun personnel dans cet organisme.</p>
    @endif
 
    <a href="{{ route('organismes.index') }}" class="btn btn-secondary mt-3">Retour</a>
 
</div>
</x-app-layout>
 