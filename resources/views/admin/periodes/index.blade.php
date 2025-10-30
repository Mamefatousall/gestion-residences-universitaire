<x-app-layout>
    <div class="container my-5">
        <h1 class="mb-4">Périodes de demande enregistrées</h1>

        {{-- Message de succès --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Bouton pour ajouter une période --}}
        <a href="{{ route('admin.periodes.create') }}" class="btn btn-success mb-3">
            Ajouter une période
        </a>

        {{-- Liste des périodes --}}
        @if($periodes->isEmpty())
            <div class="alert alert-warning">Aucune période définie.</div>
        @else
            <ul class="list-group">
                @foreach ($periodes as $periode)
                    <li class="list-group-item">
                        <strong>Début :</strong> {{ $periode->date_debut }} —
                        <strong>Fin :</strong> {{ $periode->date_fin }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app-layout>
