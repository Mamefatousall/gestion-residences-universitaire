<x-app-layout>

    <div class="container py-4">
        

        {{-- Messages --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tableau --}}
        <div class="card shadow-sm border-0">
            <h2 class="text-center fw-bold text-primary my-4">💳 Paiements des Étudiants</h2>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="bg-success text-white fw-semibold">
                            <tr>
                                <th>Étudiant</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paiements as $paiement)
                                <tr>
                                    <td>{{ $paiement->etudiant->prenom ?? 'Non trouvé' }} {{ $paiement->etudiant->nom ?? '' }}</td>
                                    <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                                    <td class="text-capitalize">{{ $paiement->methode }}</td>
                                    <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted py-4">Aucun paiement trouvé.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mb-3 d-flex justify-content-end">
    <a href="{{ route('admin.inscriptions.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-journal-text me-1"></i> Voir les Inscriptions
    </a>
</div>
            </div>
        </div>

    </div>
</x-app-layout>
