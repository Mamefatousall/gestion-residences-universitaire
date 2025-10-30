<x-app-layout>

<style>
    /* Glow autour du formulaire */
    .card.glow-form {
        box-shadow: 0 0 20px rgba(0, 255, 100, 0.3);
        animation: pulse-glow 4s ease-in-out infinite;
        transition: 0.3s;
    }

    /* Glow autour du bouton */
    .btn.glow-btn {
        position: relative;
        z-index: 1;
        overflow: hidden;
        background-color: #28a745;
        border: none;
        animation: pulse-btn 3s ease-in-out infinite;
    }

    .btn.glow-btn::before {
        content: "";
        position: absolute;
        top: -4px;
        left: -4px;
        right: -4px;
        bottom: -4px;
        background: linear-gradient(45deg, #00ff88, #00bfff, #ff00ff);
        z-index: -1;
        border-radius: 50px;
        filter: blur(10px);
        animation: gradient-glow 5s linear infinite;
    }

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(0, 255, 100, 0.3);
        }
        50% {
            box-shadow: 0 0 40px rgba(0, 255, 100, 0.6);
        }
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



    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card p-4 glow-form" style="width: 100%; max-width: 450px; border-radius: 20px;">
            <div class="text-center mb-4">
                <h4 class="fw-bold">CRÉATION DE COMPTE</h4>
                <p class="text-muted">
                    Déjà inscrit ? 
                    <a href="{{ route('login') }}" class="text-success fw-semibold">Se connecter</a>
                </p>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row">
                    {{-- Nom --}}
                    <div class="col-md-6 mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input id="nom" name="nom" type="text" class="form-control rounded-pill" required>
                    </div>

                    {{-- Prénom --}}
                    <div class="col-md-6 mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input id="prenom" name="prenom" type="text" class="form-control rounded-pill" required>
                    </div>
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input id="email" name="email" type="email" class="form-control rounded-pill" required value="{{ old('email') }}">
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input id="password" name="password" type="password" class="form-control rounded-pill" required>
                </div>

                {{-- Confirm Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control rounded-pill" required>
                </div>

                {{-- Matricule --}}
                <div class="mb-3">
                    <label for="matricule" class="form-label">Matricule</label>
                    <input id="matricule" name="matricule" type="text" class="form-control rounded-pill" required>
                </div>

                {{-- Téléphone --}}
                <div class="mb-3">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input id="telephone" name="telephone" type="text" class="form-control rounded-pill" required>
                </div>

                {{-- Sexe --}}
                <div class="mb-3">
                    <label for="sexe" class="form-label">Sexe</label>
                    <select name="sexe" id="sexe" class="form-select rounded-pill" required>
                        <option value="">-- Choisir --</option>
                        <option value="Homme" {{ old('sexe') == 'Homme' ? 'selected' : '' }}>Homme</option>
                        <option value="Femme" {{ old('sexe') == 'Femme' ? 'selected' : '' }}>Femme</option>
                    </select>
                </div>

                {{-- Ville --}}
                <div class="mb-3">
                    <label for="ville" class="form-label">Ville</label>
                    <input id="ville" name="ville" type="text" class="form-control rounded-pill" required>
                </div>

                {{-- Niveau d'étude --}}
                <div class="mb-3">
                    <label for="niveau_etude" class="form-label">Niveau d'étude</label>
                    <input id="niveau_etude" name="niveau_etude" type="text" class="form-control rounded-pill" required>
                </div>

                {{-- Submit --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-success glow-btn rounded-pill py-2 fw-semibold">
                        S'inscrire
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
