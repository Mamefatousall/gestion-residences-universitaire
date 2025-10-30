<x-app-layout>
    <div class="container py-5 d-flex justify-content-center">
        <div class="col-lg-10 col-md-11 col-sm-12">

           @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
           </div>
           @endif

            {{-- Carte de paiement --}}
            <div class="card shadow-lg border-0 animate__animated animate__fadeInDown">
                <div class="card-body bg-white p-5 rounded">

                    {{-- Titre principal --}}
                    <h2 class="text-center text-success fw-bold mb-4">
                        <i class="bi bi-credit-card-fill me-2"></i>Effectuer un Paiement
                    </h2>

                    {{-- Formulaire --}}
                    <form action="{{ route('paiement.store') }}" method="POST">
                        @csrf

                        {{-- Montant --}}
                        <div class="mb-3">
                            <label for="montant" class="form-label fw-semibold">Montant <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-cash-coin"></i></span>
                                <input type="number" name="montant" id="montant" class="form-control" placeholder="Entrez le montant" required>
                                <div class="invalid-feedback">Veuillez saisir un montant valide.</div>
                            </div>
                        </div>

                        {{-- Méthode --}}
                        <div class="mb-3">
                            <label for="methode" class="form-label fw-semibold">Moyen de paiement <span class="text-danger">*</span></label>
                            <select name="methode" id="methode" class="form-select" required>
                                <option value="" disabled selected>-- Sélectionner --</option>
                                <option value="Wave">🌊 Wave</option>
                                <option value="Orange Money">🟧 Orange Money</option>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un moyen de paiement.</div>
                        </div>

                        {{-- Référence --}}
                        <div class="mb-4">
                            <label for="reference" class="form-label fw-semibold">Référence de transaction <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                <input type="text" name="reference" id="reference" class="form-control" placeholder="Code reçu par SMS" required>
                                <div class="invalid-feedback">Veuillez saisir la référence de paiement.</div>
                            </div>
                        </div>

                        {{-- Instructions --}}
                        <div class="alert alert-info small text-muted">
                            <strong>Instructions :</strong><br>
                            Envoyez le montant au numéro <strong>77 123 45 67</strong> via l'application choisie,<br>
                            puis entrez ici la référence reçue par SMS.
                        </div>

                        {{-- Bouton --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg glow-btn">
                                <i class="bi bi-check-circle me-2"></i>Valider le Paiement
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    {{-- Script Bootstrap validation --}}
    <script>
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>

    {{-- Glow animation CSS --}}
    <style>
        .glow-btn {
            position: relative;
            z-index: 1;
            overflow: hidden;
            animation: pulse-btn 3s ease-in-out infinite;
        }

        .glow-btn::before {
            content: "";
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(45deg, #00ff88, #00bfff, #ff00ff);
            z-index: -1;
            border-radius: 10px;
            filter: blur(8px);
            animation: gradient-glow 6s linear infinite;
        }

        @keyframes pulse-btn {
            0%, 100% {
                box-shadow: 0 0 10px #00ff88;
            }
            50% {
                box-shadow: 0 0 20px #00ff88;
            }
        }

        @keyframes gradient-glow {
            0% {
                background-position: 0% 50%;
            }
            100% {
                background-position: 200% 50%;
            }
        }
    </style>
</x-app-layout>
