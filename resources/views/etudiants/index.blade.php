<x-app-layout>
    <x-slot name="header">
        <div class="bg-white py-4 shadow-sm mb-4">
            <h2 class="h3 text-success fw-bold text-center mb-0">
                <i class="bi bi-people-fill me-2"></i>Liste des étudiants acceptés
            </h2>
        </div>
    </x-slot>

    <div class="container py-4">

        {{-- ✅ Message de succès --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @php $isAdmin = Auth::user()->role === 'admin'; @endphp

        {{-- ✅ Bouton ajouter étudiant --}}
        @if($isAdmin)
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('etudiants.create') }}" class="btn btn-success shadow-sm animate__animated animate__fadeInRight">
                    <i class="bi bi-plus-circle me-1"></i> Ajouter étudiant
                </a>
            </div>
        @endif

        {{-- ✅ Tableau stylisé --}}
        <div class="card shadow-sm border-0 animate__animated animate__fadeInUp">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle mb-0">
                        <thead class="table-success text-dark">
                            <tr>
                                <th>ID</th>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Sexe</th>
                                <th>Ville</th>
                                <th>Téléphone</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Niveau</th>
                                @if($isAdmin)
                                    <th>Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($etudiants as $etudiant)
                                <tr class="animate__animated animate__fadeInUp animate__faster">
                                    <td>{{ $etudiant->etudiant_id }}</td>
                                    <td>{{ $etudiant->matricule }}</td>
                                    <td>{{ $etudiant->nom }}</td>
                                    <td>{{ $etudiant->prenom }}</td>
                                    <td>{{ $etudiant->sexe }}</td>
                                    <td>{{ $etudiant->ville }}</td>
                                    <td>{{ $etudiant->telephone }}</td>
                                    <td>{{ $etudiant->email }}</td>
                                    <td><span class="badge bg-primary">{{ $etudiant->role }}</span></td>
                                    <td>{{ $etudiant->niveau_etude }}</td>
                                    @if($isAdmin)
                                        <td>
                                            {{-- Modifier --}}
                                            <a href="{{ route('etudiants.edit', $etudiant->etudiant_id) }}"
                                               class="btn btn-sm btn-outline-warning mb-1" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- Supprimer --}}
                                            <form action="{{ route('etudiants.destroy', $etudiant->etudiant_id) }}"
                                                  method="POST"
                                                  class="d-inline-block"
                                                  onsubmit="return confirm('Confirmer la suppression ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">
                                        Aucun étudiant accepté pour le moment.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
