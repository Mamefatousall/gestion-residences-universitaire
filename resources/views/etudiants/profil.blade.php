<x-app-layout>
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


    {{-- Contenu principal --}}
    <div class="container my-5">
        <div class="card border-0 glow-form">
            <div class="card-body">

                {{-- Photo de profil et formulaire upload --}}
                <form action="{{ route('etudiant.photo.upload') }}" method="POST" enctype="multipart/form-data" id="photoForm" class="text-center mb-4">
                    @csrf
                    <input type="file" name="photo" id="photoInput" class="d-none" accept="image/*" onchange="previewPhoto(event)">

                    <div class="position-relative mx-auto" style="width: 140px;">
                        <label for="photoInput" class="rounded-circle overflow-hidden position-relative shadow" style="width: 140px; height: 140px; cursor: pointer;">
                            @if($etudiant->photo)
                                <img id="photoPreview" src="{{ asset('storage/photos/etudiants/' . $etudiant->photo) }}"
                                     class="w-100 h-100 object-fit-cover rounded-circle border border-3 border-white" alt="Photo de profil">
                            @else
                                <div id="photoPreview"
                                     class="d-flex align-items-center justify-content-center bg-light text-muted rounded-circle border border-3 border-white"
                                     style="width: 140px; height: 140px;">
                                    <i class="bi bi-person-circle fs-1"></i>
                                </div>
                            @endif
                            <div class="position-absolute bottom-0 w-100 text-center bg-dark bg-opacity-50 text-white small py-1">
                                Modifier la photo
                            </div>
                        </label>
                    </div>
                </form>

                {{-- Nom complet --}}
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark mb-1">{{ $etudiant->prenom }} {{ strtoupper($etudiant->nom) }}</h2>
                    <p class="text-muted">Étudiant(e)</p>
                </div>

                {{-- Informations personnelles --}}
                <h3 class="card-title mb-4">📄 Informations personnelles</h3>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item"><strong>Email :</strong> {{ $etudiant->email }}</li>
                    <li class="list-group-item"><strong>Sexe :</strong> {{ $etudiant->sexe }}</li>
                    <li class="list-group-item"><strong>Ville :</strong> {{ $etudiant->ville }}</li>
                    <li class="list-group-item"><strong>Téléphone :</strong> {{ $etudiant->telephone }}</li>
                    <li class="list-group-item"><strong>Matricule :</strong> {{ $etudiant->matricule }}</li>
                    <li class="list-group-item"><strong>Niveau d'étude :</strong> {{ $etudiant->niveau_etude }}</li>
                </ul>

                {{-- Inscriptions --}}
                <h3 class="card-title mb-3">📚 Inscriptions Annuelles</h3>
                @if ($etudiant->inscriptions->isEmpty())
                    <p class="text-muted">Aucune inscription enregistrée.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Année universitaire</th>
                                    <th>DateInscription </th>
                                    <th>Type d’inscription</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($etudiant->inscriptions as $inscription)
                                    <tr>
                                        <td>{{ $inscription->annee_universitaire }}</td>
                                        <td>{{ $inscription->DateInscription }}</td>
                                        <td>{{ $inscription->TypeInscription }}</td>
                                        <td>
                                          {{ $inscription->created_at ? $inscription->created_at->format('d/m/Y') : 'Non défini' }}
                                       </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                {{-- Paiements --}}
                <h3 class="card-title mb-3">💰 Paiements/Mois</h3>
                @if ($etudiant->paiements->isEmpty())
                   <p class="text-muted">Aucun paiement enregistré.</p>
               @else
                   <div class="table-responsive">
                       <table class="table table-bordered table-hover align-middle text-center">
                          <thead class="table-light">
                               <tr>
                                   <th>Montant</th>
                                   <th>Méthode</th>
                                   <th>Date du paiement</th>
                              </tr>
                          </thead>
                          <tbody>
                          @foreach ($etudiant->paiements as $paiement)
                          <tr>
                              <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                              <td>{{ ucfirst($paiement->methode) }}</td>
                              <td>
                                   {{ $paiement->date_paiement
                                    ? \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i')
                                    : 'Non défini' }}
                               </td>
                          </tr>
                         @endforeach
                      </tbody>
                  </table>
              </div>
          @endif


            </div>
        </div>
    </div>

    {{-- JS pour la prévisualisation --}}
    <script>
        function previewPhoto(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const photoPreview = document.getElementById('photoPreview');

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-100 h-100 object-fit-cover rounded-circle border border-3 border-white shadow';
                    img.id = 'photoPreview';

                    photoPreview.parentNode.replaceChild(img, photoPreview);
                    document.getElementById('photoForm').submit();
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
