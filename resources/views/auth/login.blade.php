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

        <div class="card p-4 glow-form" style="width: 100%; max-width: 450px; border-radius: 20px;  margin-left: 170px;">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-dark">SERVICE D'AUTHENTIFICATION</h4>
                    <p class="text-muted">
                        Pas de compte ? 
                        <a href="{{ route('register') }}" class="text-success fw-semibold">Créer un compte</a>
                    </p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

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

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input id="email" type="email" class="form-control rounded-pill bg-light border-0" name="email" value="{{ old('email') }}" required autofocus>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Mot de passe</label>
                        <input id="password" type="password" class="form-control rounded-pill bg-light border-0" name="password" required autocomplete="current-password">
                    </div>

                    {{-- Forgot Password --}}
                    <div class="mb-3 text-end">
                        @if (Route::has('password.request'))
                            <a class="text-success fw-semibold text-decoration-none" href="{{ route('password.request') }}">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    {{-- Submit --}}
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success glow-btn rounded-pill py-2 fw-semibold">
                           Se connecter
                      </button>

                    </div>
                </form>
           
        </div>

        {{-- Footer --}}
        <div class="text-center mt-4 text-muted small" style="position: relative; z-index: 1;">
            <a href="/" class="mx-2 text-decoration-none text-dark">Accueil</a>
            <a href="#" class="mx-2 text-decoration-none text-dark">Contact</a>
            <a href="https://uahb.sn" class="mx-2 text-decoration-none text-dark">Site web uahb</a>
        </div>
    </div>
</x-app-layout>





