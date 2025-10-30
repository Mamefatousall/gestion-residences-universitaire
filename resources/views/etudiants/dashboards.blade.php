<x-app-layout>
    <div class="w-100 px-5 py-5"> 
        <div class="row justify-content-center">
            <div class="col-50"> 
                <div class="card shadow-sm border-0">
                    <div class="card-body bg-white p-5 rounded">

                        {{-- ✅ Titre principal --}}
                        <h2 class="text-center text-success display-6 fw-bold mb-4">Espace Étudiant</h2>

                        {{-- ✅ Message de bienvenue --}}
                        <div class="bg-light p-4 rounded border-start border-4 border-success mb-4">
                            <h4 class="text-success fw-bold mb-2">Bienvenue dans votre espace étudiant 👋</h4>
                            <p class="mb-0 text-dark">
                                Nous sommes ravis de vous accueillir sur la plateforme de gestion des logements de l’UCAD.
                                Ici, vous pouvez soumettre votre demande de logement, suivre son statut, consulter les périodes de dépôt, 
                                effectuer vos paiements et bien plus encore.<br><br>
                                Prenez un moment pour explorer votre espace personnel. En cas de besoin, notre équipe reste à votre écoute pour vous accompagner.
                            </p>
                        </div>

                        {{-- ✅ Sous-titre --}}
                        <h4 class="text-success fw-bold mb-3">Période de demande de logement</h4>

                        @if ($periode)
                            <div class="alert alert-info">
                                <strong>Période de demande pour l’année en cours :</strong><br>
                                Du <strong>{{ \Carbon\Carbon::parse($periode->date_debut)->format('d/m/Y') }}</strong>
                                au <strong>{{ \Carbon\Carbon::parse($periode->date_fin)->format('d/m/Y') }}</strong>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                Aucune période de demande n’est définie pour l’année {{ now()->year }}.
                            </div>
                        @endif

                        {{-- ✅ Paiement selon statut --}}
                        <div class="mt-4">
                            @if (auth()->user()->etudiant->statut == 1)
                                <a href="{{ route('paiement.form') }}" class="btn btn-success px-4 py-2">
                                    Effectuer un paiement
                                </a>
                            @else
                                <p class="text-muted">Vous devez être accepté pour effectuer un paiement.</p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

