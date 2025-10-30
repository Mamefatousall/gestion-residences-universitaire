<x-app-layout>
    <div class="container py-4">

        <h2 class="text-center fw-bold text-success my-4">📘 Liste des Inscriptions</h2>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Nom Complet</th>
                                <th>Matricule</th>
                                <th>Année Universitaire</th>
                                <th>Date d'Inscription</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inscriptions as $inscription)
                                <tr>
                                    <td>{{ $inscription->etudiant->prenom ?? '' }} {{ $inscription->etudiant->nom ?? '' }}</td>
                                    <td>{{ $inscription->etudiant->matricule ?? 'N/A' }}</td>
                                    <td>{{ $inscription->annee_universitaire }}</td>
                                    <td>{{ \Carbon\Carbon::parse($inscription->DateInscription)->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted py-4">Aucune inscription trouvée.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
