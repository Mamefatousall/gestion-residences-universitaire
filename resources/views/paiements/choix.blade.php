<x-app-layout>
    <div class="container py-5 d-flex justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <div class="card shadow-lg border-0 animate__animated animate__fadeInDown">
                <div class="card-body bg-white p-5 rounded text-center">

                    <h2 class="fw-bold text-success mb-4">Choisissez le type de paiement</h2>

                    <div class="row g-4">

                        {{-- Bouton Inscription --}}
                        <div class="col-md-6">
                            <form action="{{ route('paiement.inscription') }}" method="GET">
                                <button type="submit" class="btn btn-primary w-100 py-3 fs-5">
                                    📘 Paiement d'Inscription
                                </button>
                            </form>
                        </div>

                        {{-- Bouton Paiement du Mois --}}
                        <div class="col-md-6">
                            <form action="{{ route('paiement.form') }}" method="GET">
                                <button type="submit" class="btn btn-success w-100 py-3 fs-5">
                                    💳 Paiement du Mois
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
