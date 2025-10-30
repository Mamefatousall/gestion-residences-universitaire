<x-app-layout>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="card shadow-sm border-0">
                    <div class="card-body bg-white p-5 rounded">

                        {{-- ✅ Titre principal --}}
                        <h2 class="text-center text-success display-6 fw-bold mb-5">
                            <i class="fas fa-bed me-2"></i>Ma chambre
                        </h2>

                        {{-- Messages flash --}}
                        @if(session('success'))
                            <div class="alert alert-success text-center">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger text-center">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- ✅ Blocs affichés deux par deux --}}
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="border rounded">
                                    <div class="bg-light px-3 py-2 fw-bold">Numéro de chambre :</div>
                                    <div class="bg-white px-3 py-2">{{ $chambre->numero }}</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="border rounded">
                                    <div class="bg-light px-3 py-2 fw-bold">Type </div>
                                    <div class="bg-white px-3 py-2">{{ ucfirst($chambre->type) }}</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="border rounded">
                                    <div class="bg-light px-3 py-2 fw-bold">Capacité </div>
                                    <div class="bg-white px-3 py-2">{{ $chambre->capacite }} personne(s)</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="border rounded">
                                    <div class="bg-light px-3 py-2 fw-bold">Date de début </div>
                                    <div class="bg-white px-3 py-2">
                                        {{ \Carbon\Carbon::parse($date_debut)->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="border rounded">
                                    <div class="bg-light px-3 py-2 fw-bold">Date de fin </div>
                                    <div class="bg-white px-3 py-2">
                                        {{ \Carbon\Carbon::parse($date_fin)->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ✅ Bloc colocataires en entier --}}
                        <div class="mt-5 border rounded">
                            <div class="bg-light px-3 py-3 fw-bold text-success text-center display-6">Colocataires</div>
                            <div class="bg-white px-3 py-3">
                                @if($colocataires->isEmpty())
                                    <p class="text-muted mb-0">Aucun colocataire pour le moment.</p>
                                @else
                                    <ul class="mb-0">
                                        @foreach($colocataires as $colocataire)
                                            <li>
                                                {{ $colocataire->etudiant->prenom }} {{ $colocataire->etudiant->nom }}
                                                ({{ $colocataire->etudiant->email }})
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
