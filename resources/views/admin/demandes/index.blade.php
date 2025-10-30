<x-app-layout>
    {{-- Arrière-plan blanc sur toute la page --}}
    <div class="bg-white min-vh-100">

        <div class="container bg-white p-4 rounded shadow-sm mb-5">
            {{-- Messages --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-4 rounded shadow-sm text-center mb-4">
                <h2 class="text-center text-success display-6 fw-bold mb-5">
                    <i class="fas fa-bed me-2"></i>Liste des demandes de logement
                </h2>
                <p class="text-muted mt-1">
                    Il y a actuellement <strong>{{ $nombreEnAttente }}</strong> demande(s) en attente.
                </p>
            </div>

            {{-- Filtrage par statut --}}
            <form method="GET" action="{{ route('admin.demandes.index') }}" class="row g-3 mb-4 align-items-end">
                <div class="col-auto">
                    <label for="statut" class="form-label fw-semibold text-black">Filtrer par statut :</label>
                </div>
                <div class="col-auto">
                    <select name="statut" id="statut" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Tous --</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="accepte" {{ request('statut') == 'accepte' ? 'selected' : '' }}>Acceptée</option>
                        <option value="refuse" {{ request('statut') == 'refuse' ? 'selected' : '' }}>Refusée</option>
                    </select>
                </div>
            </form>

            {{-- Tableau --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>...</th>
                            <th>Étudiant</th>
                            <th>Email</th>
                            <th>Objet</th>
                            <th>Motivation</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Chambre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($demande as $item)
                            <tr>
                                <td>{{ $item->demande_logement_id }}</td>
                                <td>
                                    <a href="{{ route('admin.demandes.show', $item->demande_logement_id) }}"
                                       class="text-primary" title="Voir détails">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </a>
                                </td>
                                <td>{{ $item->etudiant->nom ?? 'Inconnu' }} {{ $item->etudiant->prenom ?? '' }}</td>
                                <td>{{ $item->etudiant->email ?? 'N/A' }}</td>
                                <td>{{ $item->objet_demande }}</td>
                                <td class="text-start">
                                    {{ \Illuminate\Support\Str::limit($item->contenu, 100, '...') }}
                                </td>
                                <td>{{ $item->date_soumission }}</td>
                                <td>
                                    @if($item->statut === 'accepte')
                                        <span class="badge bg-success">Acceptée</span>
                                    @elseif($item->statut === 'refuse')
                                        <span class="badge bg-danger">Refusée</span>
                                    @else
                                        <span class="badge bg-warning text-dark">En attente</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->etudiant && $item->etudiant->chambreEtudiant)
                                        Chambre {{ $item->etudiant->chambreEtudiant->chambre->numero ?? 'Inconnue' }}
                                    @else
                                        <span class="text-muted">Non affectée</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->statut === 'en_attente')
                                       {{-- Refuser --}}
                                       <form action="{{ route('admin.demandes.refuser', $item->demande_logement_id) }}" method="POST" class="d-inline-block">
                                          @csrf
                                          <button class="btn btn-sm btn-danger mb-1">Refuser</button>
                                       </form>

                                       {{-- Accepter + Affecter --}}
                                      <form action="{{ route('admin.demandes.accepter.auto', $item->demande_logement_id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Accepter automatiquement et affecter une chambre ?')">
                                          @csrf
                                          <button type="submit" class="btn btn-sm btn-primary">Accepter + Affecter</button>
                                      </form>
                                   @elseif($item->statut === 'accepte')
                                       {{-- Vérifier s'il a déjà une affectation --}}
                                       @php
                                       $hasAffectation = $item->etudiant && $item->etudiant->chambreEtudiant;
                                   @endphp

                                   @if(!$hasAffectation)
                                       <a href="{{ route('admin.demandes.affecter', $item->demande_logement_id) }}" class="btn btn-sm btn-info">Affecter une chambre</a>
                                   @else
                                       <span class="text-muted">Déjà affecté</span>
                                  @endif
                                  @else
                                     <span class="text-muted">Aucune action</span>
                                 @endif

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">Aucune demande enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
