<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Mon Logement') }}</title>

    <style>
    .nav-btn {
        padding: 10px 24px;
        border-radius: 25px;
        background-color: transparent;
        border: 1px solid transparent;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        font-family: 'Figtree', sans-serif;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .nav-btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
        border-color: white;
    }

    .nav-btn.active {
        background-color: green;
        color: black !important;
        font-weight: 700;
        border-color: white;
    }

    .btn,
.nav-btn {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.btn:hover,
.nav-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(255, 255, 255, 0.3);
}

</style>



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

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- À placer dans la balise <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body class="bg-gray-100 font-sans antialiased" style="margin: 0; padding: 0;">
    <div 
        style="position: relative; min-height: 100vh;
               background-image: url('/images/background.jpg'); 
               background-size: cover;
               background-position: center;
               background-repeat: no-repeat;">
        
        <!-- Overlay noir semi-transparent -->
        <div style="position: absolute; inset: 0; background-color: rgba(0, 0, 0, 0.74); z-index: 0;"></div>

        <!-- CONTENU PAR-DESSUS -->
        <div style="position: relative; z-index: 1;">

            <!-- NAVIGATION -->
            <nav class="bg-transparent mb-4 animate__animated animate__fadeInDown">
    <div class="container d-flex justify-content-between align-items-center py-3">
        
        {{-- Bouton retour + Logo alignés à gauche --}}
        <div class="d-flex align-items-center gap-3 animate__animated animate__fadeInLeft">
            <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm d-flex align-items-center">
               <i class="bi bi-arrow-left me-1"></i>
           </a>

            <a href="{{ url('/') }}" class="d-flex align-items-center text-white text-decoration-none">
                <img src="/images/ucad-logo.png" alt="UCAD Logo" style="height: 40px;" class="me-2">
            </a>
        </div>

        {{-- Navigation centrée --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 flex-grow-1">
            @php
    // Récupère le nom de la route actuelle
    $currentRoute = Route::currentRouteName();
@endphp

{{-- N'affiche les liens que si on n'est PAS sur la page du profil étudiant --}}
@if(!in_array($currentRoute, ['etudiant.profil', 'paiement.form','paiement.choix','paiement.inscription', 'admin.inscriptions.index' ]))
    {{-- Liens de navigation habituels --}}
    @auth
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('etudiants.index') }}"
                class="nav-btn {{ request()->routeIs('etudiants.index') ? 'active' : '' }}">
                Étudiants
            </a>
            <a href="{{ route('chambres.index') }}"
                class="nav-btn {{ request()->routeIs('chambres.index') ? 'active' : '' }}">
                Chambres
            </a>
            <a href="{{ route('admin.demandes.index') }}"
                class="nav-btn {{ request()->routeIs('admin.demandes.index') ? 'active' : '' }}">
                Demandes
            </a>
            <a href="{{ route('admin.periodes.index') }}"
                class="nav-btn {{ request()->routeIs('admin.periodes.index') ? 'active' : '' }}">
                Périodes
            </a>
        @elseif(Auth::user()->role === 'etudiant')
            <a href="{{ route('etudiants.dashboards') }}"
                class="nav-btn {{ request()->routeIs('etudiants.dashboards') ? 'active' : '' }}">
                Accueil
            </a>
            <a href="{{ route('demande-logement.create') }}"
                class="nav-btn {{ request()->routeIs('demande-logement.create') ? 'active' : '' }}">
                Soumettre demande
            </a>
            <a href="{{ route('demande-logement.etat') }}"
                class="nav-btn {{ request()->routeIs('demande-logement.etat') ? 'active' : '' }}">
                État de la demande
            </a>
            <a href="{{ route('etudiant.ma.chambre') }}"
                class="nav-btn {{ request()->routeIs('etudiant.ma.chambre') ? 'active' : '' }}">
                Ma chambre
            </a>
        @endif
    @endauth
@endif

        </div>

        <div class="d-flex align-items-center gap-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Dex</button>
                </form>
        </div>
    </div>
</nav>


            <!-- HEADER -->
            @if (isset($header))
                <header class="mb-4 text-center text-white">
                    <div class="max-w-7xl mx-auto py-3 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- CONTENU PRINCIPAL -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
                {{ $slot }}
            </main>

        </div>
    </div>
</body>

</html>
