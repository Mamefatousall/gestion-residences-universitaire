<x-app-layout>
    <div class="container py-5 d-flex justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0 animate__animated animate__fadeInDown">
                <div class="card-body bg-white p-5 rounded">

                    <h2 class="text-center text-primary fw-bold mb-4">
                        📘 Paiement d'Inscription
                    </h2>

                    <form action="{{ route('paiement.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="type_paiement" value="Inscription">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Montant</label>
                            <input type="number" name="montant" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Moyen de paiement</label>
                            <select name="TypeInscription" class="form-select" required>
                                <option value="Wave">🌊 Wave</option>
                                <option value="Orange Money">🟧 Orange Money</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">DateInscription</label>
                            <input type="date" name="DateInscription" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Annee Universitaire</label>
                            <input type="text" name="annee_universitaire" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Statut</label>
                            <input type="text" name="statut" class="form-control">
                        </div>

                        

                        <button type="submit" class="btn btn-primary w-100">
                            Valider 
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
