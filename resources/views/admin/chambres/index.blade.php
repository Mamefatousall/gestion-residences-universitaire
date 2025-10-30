<x-app-layout>
    <div class=" bg-white">
    

    <div class="container py-4">
        {{-- ✅ Bouton d'ajout --}}

        <div class=" py-8 text-center shadow-sm mb-8">
            <h2 class="text-center text-success display-6 fw-bold mb-5">
                <i class="fas fa-bed me-2"></i>Liste des chambres
            </h2>
        </div>
        <div class="mb-3 text-end">
            <a href="{{ route('chambres.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Ajouter une chambre
            </a>
        </div>

        {{-- ✅ Messages de session --}}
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



        {{-- ✅ Tableau des chambres --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Numéro</th>
                        <th>Type</th>
                        <th>Capacité</th>
                        <th>Disponibilité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($chambres as $chambre)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $chambre->numero }}</td>
                            <td>{{ $chambre->type }}</td>
                            <td>{{ $chambre->capacite }}</td>
                            <td>
                                @if($chambre->disponibilite)
                                    <span class="badge bg-success">Disponible</span>
                                @else
                                    <span class="badge bg-danger">Occupée</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('chambres.edit', ['chambre' => $chambre->chambre_id]) }}"
                                   class="btn btn-sm btn-outline-warning" title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('chambres.destroy', ['chambre' => $chambre->chambre_id]) }}"
                                      method="POST"
                                      class="d-inline-block"
                                      onsubmit="return confirm('Supprimer cette chambre ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted py-4">Aucune chambre disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ✅ Pagination --}}
        <div class="mt-3">
            {{ $chambres->links() }}
        </div>

         @php
    $isAdmin = Auth::user()->role === 'admin';
@endphp

@if($isAdmin)
    <div class="card mt-5">
        <div class="card-body">
            <h5 class="card-title text-center">Occupation des chambres (par numéro)</h5>
            <canvas id="chambresChart" height="100"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('chambresChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Nombre d’occupants',
                    data: {!! json_encode($data) !!},
                    backgroundColor: {!! json_encode($colors) !!}
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1,
                        title: {
                            display: true,
                            text: 'Occupants'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Chambres'
                        }
                    }
                }
            }
        });
    </script>
@endif


    </div>
</x-app-layout>
