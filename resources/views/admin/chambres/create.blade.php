<x-app-layout>

   <div class="container py-4 bg-white">
    <div class="container py-4">

    <div class="bg-white py-3 text-center shadow-sm mb-4">
            <h2 class="h4 text-success fw-bold">Ajouter une chambre</h2>
        </div>
        {{-- 🔙 Lien de retour --}}
        <div class="mb-3">
            <a href="{{ route('chambres.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour à la liste des chambres
            </a>
        </div>

        {{-- ❗ Erreurs de validation --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 📝 Formulaire --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('chambres.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="numero" class="form-label fw-semibold">Numéro de la chambre</label>
                        <input type="text" name="numero" id="numero" value="{{ old('numero') }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label fw-semibold">Type de chambre</label>
                        <input type="text" name="type" id="type" value="{{ old('type') }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="capacite" class="form-label fw-semibold">Capacité</label>
                        <input type="number" name="capacite" id="capacite" value="{{ old('capacite') }}"
                               class="form-control" required min="1">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
