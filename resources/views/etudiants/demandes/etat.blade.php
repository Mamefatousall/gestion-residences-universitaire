<x-app-layout>

    <div class="container-fluid px-5 my-5">
        <h2 class="text-center text-white display-6 fw-bold mt-4">
            État de votre demande
        </h2>
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10 card glow-form">



                {{-- ✅ Message d’accueil personnalisé --}}
                <div class="bg-light p-4 rounded border-start border-4 border-success mb-4 mt-3">
                    <h5 class="text-success fw-bold mb-2">Bonjour {{ Auth::user()->name }} 👋</h5>
                    <p class="mb-0 text-dark">
                        Cet espace vous permet de suivre le traitement de votre demande de logement universitaire.
                        Vous pouvez voir si votre demande est toujours en cours, acceptée ou refusée.
                    </p>
                </div>

                {{-- Message de succès --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Aucune demande --}}
                @if (!$demande)
                    <div class="card shadow border-0">
                        <div class="card-body p-5 bg-white rounded">
                            <form>
                                <div class="mb-4">
                                    <div class="alert alert-danger mb-0">
                                        <strong>Attention :</strong> Vous n'avez soumis aucune demande de logement.
                                    </div>
                                </div>
                                <div class="text-end">
                                    <a href="{{ route('demande-logement.create') }}" class="btn btn-success">
                                        Soumettre une demande
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="card shadow border-0">
                        <div class="card-body p-5 bg-white rounded">

                            <form>
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Date de soumission</label>
                                    <input type="text" class="form-control bg-light" value="{{ $demande->date_soumission }}" readonly>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Objet de la demande</label>
                                    <input type="text" class="form-control bg-light" value="{{ $demande->objet_demande }}" readonly>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Statut</label>
                                    <input type="text" class="form-control bg-light fw-semibold 
                                        @if($demande->statut === 'en_attente') text-warning
                                        @elseif($demande->statut === 'refuse') text-danger
                                        @elseif($demande->statut === 'accepte') text-success
                                        @endif" 
                                        value="@if ($demande->statut === 'en_attente') En attente
                                               @elseif ($demande->statut === 'refuse') Refusée
                                               @elseif ($demande->statut === 'accepte') Acceptée
                                               @endif" readonly>
                                </div>

                                @if ($demande->statut === 'accepte')
                                    <div class="text-end">
                                        <a href="{{ route('etudiant.ma.chambre') }}" class="btn btn-primary">
                                            Voir votre chambre
                                        </a>
                                    </div>
                                @endif
                            </form>

                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
