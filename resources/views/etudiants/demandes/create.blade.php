<x-app-layout>
    <div class="w-100 px-5 py-5">
        <div class="row justify-content-center">
            <div class="col-12">

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($demande)
                    {{-- ✅ Carte blanche avec texte centré et titre en vert --}}
                    <div class="d-flex justify-content-center">
                        <div class="card shadow-sm border-0 w-100" style="max-width: 700px;">
                            <div class="card-body bg-white p-5 text-center">
                                <h2 class="text-success fw-bold mb-4">
                                    Demande déjà soumise
                                </h2>
                                <div class="alert alert-warning">
                                    Vous avez déjà soumis une demande pour cette année depuis le 
                                    <strong>{{ $demande->date_soumission }}</strong>.
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- ✅ Formulaire avec le titre en vert --}}
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <h2 class="text-center text-success display-6 fw-bold mb-4">
                                Soumettre une demande de logement
                            </h2>

                            <h4 class="mb-4 text-success text-center fw-bold">
                                Formulaire de demande
                            </h4>

                            <form method="POST" action="{{ route('demande-logement.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-4">
                                    <label for="objet_demande" class="form-label fw-bold">Objet de la demande</label>
                                    <input type="text" name="objet_demande" class="form-control rounded" 
                                           placeholder="Ex : Logement en chambre double" required>
                                </div>

                                <div class="mb-4">
                                    <label for="contenu" class="form-label fw-bold">Motivation de la demande</label>
                                    <textarea name="contenu" class="form-control rounded" rows="8"
                                              placeholder="Expliquez pourquoi vous sollicitez un logement universitaire (situation financière, éloignement, santé...)"
                                              required></textarea>
                                </div>

                                <div class="mb-4">
                                   <label for="certificat_inscription" class="form-label fw-bold">
                                     📎 Certificat d'inscription (PDF / Image) <span class="text-danger">*</span>
                                  </label>
                                  <input type="file" name="certificat_inscription" class="form-control" accept=".pdf,image/*" required>
                              </div>


                              <div class="mb-4">
                                    <label for="attestation_medicale" class="form-label fw-bold">
                                      🏥 Attestation médicale ou certificat de visite <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="attestation_medicale" class="form-control" accept=".pdf,image/*" required>
                              </div>


                              <div class="mb-4">
                                    <label for="piece_identite" class="form-label fw-bold">
                                        🆔 Pièce d'identité / carte d'étudiant / passeport <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="piece_identite" class="form-control" accept=".pdf,image/*" required>
                              </div>


                                <div class="mb-4">
                                    <label for="date_soumission" class="form-label fw-bold">Date de soumission</label>
                                    <input type="date" name="date_soumission" class="form-control rounded" required>
                                </div>

                                <div class="text-end mt-4">
                                    <button type="submit" class="btn btn-success px-4 rounded">
                                        <i class="bi bi-send me-1"></i> Envoyer la demande
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
<style>
    .full-width-container {
    width: 100%;
    max-width: 1600px; /* tu peux ajuster selon la taille de l'écran */
    margin: auto;
    padding: 2rem;
}

</style>