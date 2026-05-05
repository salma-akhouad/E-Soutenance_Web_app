<x-app-layout>
<div class="container my-4">
 
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Détails Personnel</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('personnels.edit', $personnel->cd_per) }}" class="btn btn-warning">Éditer</a>
            <form action="{{ route('personnels.destroy', $personnel->cd_per) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('Supprimer?')">Supprimer</button>
            </form>
        </div>
    </div>
 
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Informations Personnelles</h5>
                    <table class="table table-borderless table-sm">
                        <tr><th>ID</th><td>{{ $personnel->cd_per }}</td></tr>
                        <tr><th>Civilité</th><td>{{ $personnel->civilite_per }}</td></tr>
                        <tr><th>Prénom</th><td>{{ $personnel->lib_pren_per }}</td></tr>
                        <tr><th>Nom</th><td>{{ $personnel->ubi_nom_per }}</td></tr>
                        <tr><th>Date Naissance</th><td>{{ $personnel->date_nas_per?->format('d/m/Y') }}</td></tr>
                        <tr><th>Téléphone</th><td>{{ $personnel->tel_per }}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Informations Professionnelles</h5>
                    <table class="table table-borderless table-sm">
                        <tr><th>Email</th><td>{{ $personnel->mail_per }}</td></tr>
                        <tr><th>Email Inst.</th><td>{{ $personnel->mail_inst ?? 'N/A' }}</td></tr>
                        <tr><th>Type</th><td><span class="badge bg-info">{{ $personnel->type_per }}</span></td></tr>
                        <tr><th>Organisme</th><td>{{ $personnel->organisme->intitule_org ?? 'N/A' }}</td></tr>
                        <tr><th>Grade</th><td>{{ $personnel->grade->intitule_gd ?? 'N/A' }}</td></tr>
                        <tr><th>Statut</th>
                            <td>
                                @if($personnel->validee_per)
                                    <span class="badge bg-success">Validé</span>
                                @else
                                    <span class="badge bg-warning text-dark">En attente</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
 
    <a href="{{ route('personnels.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
 
</div>
</x-app-layout>