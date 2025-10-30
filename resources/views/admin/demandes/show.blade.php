<x-app-layout>
    

    <div class="bg-light min-vh-100 py-5">
        <div class="bg-white py-4 mb-4 shadow rounded text-center">
            <h2 class="h4 text-success fw-bold m-0">Détails de la demande de logement</h2>
        </div>
        <div class="container">
            <div class="card shadow-lg">
                <div class="card-body text-dark">

                    {{-- Informations étudiant --}}
                    <h5 class="card-title border-bottom pb-2 text-success">Informations sur l'étudiant</h5>
                    <p><strong>Nom :</strong> {{ $demande->etudiant->nom }} {{ $demande->etudiant->prenom }}</p>
                    <p><strong>Email :</strong> {{ $demande->etudiant->email }}</p>

                    <hr>

                    {{-- Objet de la demande --}}
                    <h5 class="card-title border-bottom pb-2 text-success">Objet de la demande</h5>
                    <p class="text-justify">{{ $demande->objet_demande }}</p>

                    {{-- Motivation --}}
                    <h5 class="card-title border-bottom pb-2 mt-4 text-success">Motivation</h5>
                    <p class="text-justify">{{ $demande->contenu }}</p>

                    {{-- Certificat d’inscription  --}}
                    <h5>Certificat d’inscription :</h5>
                    <a href="{{ asset('storage/' . $demande->certificat_inscription) }}" target="_blank">Voir le certificat</a>

                    <p><strong>Attestation médicale :</strong>
                      <a href="{{ asset('storage/' . $demande->attestation_medicale) }}" target="_blank">Télécharger</a>
                   </p>

                   <p><strong>Pièce d'identité :</strong>
                       <a href="{{ asset('storage/' . $demande->piece_identite) }}" target="_blank">Télécharger</a>
                   </p>

                    {{-- Retour --}} 
                    <div class="mt-4 border-top pt-3">
                        <a href="{{ route('admin.demandes.index') }}" class="btn btn-outline-primary btn-sm">
                            ← Retour à la liste
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
