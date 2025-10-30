<x-app-layout>
    <div class="container my-5">
        <h1 class="mb-4">Définir une période de demande</h1>

        {{-- Affichage des erreurs --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulaire --}}
        <form action="{{ route('admin.periodes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="date_debut" class="form-label">Date début :</label>
                <input type="date" name="date_debut" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="date_fin" class="form-label">Date fin :</label>
                <input type="date" name="date_fin" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
</x-app-layout>
