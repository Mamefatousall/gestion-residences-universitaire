<x-app-layout>

    <div class="container my-5">
        
        <div class="col-lg-8 col-md-10 mx-auto bg-white border rounded shadow-sm p-4">
            <div class="bg-white py-3 text-center shadow-sm mb-4">
            <h2 class="h4 text-success fw-bold">
                Affecter une chambre à {{ $demande->etudiant->prenom }} {{ $demande->etudiant->nom }}
            </h2>
        </div>
            {{-- Message d'erreur général --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Erreurs de validation --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulaire d'affectation --}}
            <form method="POST" action="{{ route('chambre-etudiant.store') }}">
                @csrf

                <input type="hidden" name="etudiant_id" value="{{ $demande->etudiant_id }}">
                <input type="hidden" name="demande_logement_id" value="{{ $demande->demande_logement_id }}">

                {{-- Chambre --}}
                <div class="mb-3">
                    <label for="chambre_id" class="form-label fw-semibold">Choisir une chambre</label>
                    <select name="chambre_id" id="chambre_id" class="form-select" required>
                        <option value="" disabled selected>-- Sélectionnez une chambre --</option>
                        @foreach($chambres as $chambre)
                            <option value="{{ $chambre->chambre_id }}">
                                Chambre n°{{ $chambre->numero }} | Type : {{ $chambre->type }} | Capacité : {{ $chambre->capacite }} | Restantes : {{ $chambre->placesRestantes() }}
                            </option>
                        @endforeach
                    </select>
                    @error('chambre_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Date de début --}}
                <div class="mb-3">
                    <label for="date_debut" class="form-label fw-semibold">Date de début</label>
                    <input type="date" name="date_debut" id="date_debut" class="form-control" required>
                    @error('date_debut')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Date de fin --}}
                <div class="mb-4">
                    <label for="date_fin" class="form-label fw-semibold">Date de fin</label>
                    <input type="date" name="date_fin" id="date_fin" class="form-control" required>
                    @error('date_fin')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Bouton --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        Enregistrer l’affectation
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
<style>
    label {
        color: #000 !important;
    }
</style>
