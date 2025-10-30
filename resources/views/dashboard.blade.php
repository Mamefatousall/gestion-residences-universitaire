<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mon Logement</title>

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>


    <style>
    .dashboard-btn {
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .dashboard-btn:hover {
        background-color: #198754 !important; /* vert Bootstrap */
        color: white !important;
    }

    .dashboard-btn {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.dashboard-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

/* Animation en cascade */
.dashboard-box {
    animation: fadeInUp 1s ease both;
    opacity: 0;
}

@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>

</head>
<body>

{{-- IMAGE DE FOND + OVERLAY --}}
<div style="position: relative; min-height: 100vh; background-image: url('/images/background.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    
    {{-- Overlay noir transparent --}}
    <div style="position: absolute; inset: 0; background-color: rgba(0, 0, 0, 0.71); z-index: 0;"></div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent" style="position: relative; z-index: 1;">
        <div class="container-fluid px-4 py-3">
            {{-- Logo --}}
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="/images/ucad-logo.png" alt="Logo" style="height: 40px; margin-right: 10px;">
                <span class="fw-bold fs-5 ">Mon Logement</span>
            </a>

            {{-- Déconnexion --}}
            <div class="d-flex">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light bg-red">
                        <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- CONTENU --}}
    <div class="container py-5" style="position: relative; z-index: 1; margin-top: 60px;">

        <div class="row justify-content-center">

            @if(auth()->user()->role === 'etudiant')

                {{-- Mon Profil --}}
                <div class="col-md-4 mb-4">
                    <form action="{{ route('etudiant.profil') }}" method="GET">
                        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
                            <div class="fs-1 mb-2">👤</div>
                            <h4 class="fw-bold text-dark">Mon Profil</h4>
                            <p class="text-muted small">Infos personnelles et académiques</p>
                        </button>
                    </form>
                </div>

                {{-- Mon Logement --}}
                <div class="col-md-4 mb-4">
                    <form action="{{ route('etudiants.dashboards') }}" method="GET">
                        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
                            <div class="fs-1 mb-2">🏠</div>
                            <h4 class="fw-bold text-dark">Mon Logement</h4>
                            <p class="text-muted small">Demande et état</p>
                        </button>
                    </form>
                </div>

                {{-- Paiement --}}
<div class="col-md-4 mb-4">
    <form action="{{ route('paiement.choix') }}" method="GET">
        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
            <div class="fs-1 mb-2">💳</div>
            <h4 class="fw-bold text-dark">Paiement</h4>
            <p class="text-muted small">Frais d'inscription ou du mois</p>
        </button>
    </form>
</div>


                {{-- Actualités --}}
                <div class="col-md-4 mb-4">
                    <form action="https://www.ucad.sn/index.php/demande-dequivalence" method="GET">
                        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
                            <div class="fs-1 mb-2">📰</div>
                            <h4 class="fw-bold text-dark">Actualités</h4>
                            <p class="text-muted small">Infos récentes</p>
                        </button>
                    </form>
                </div>

                {{-- Support --}}
                <div class="col-md-4 mb-4">
                    <form action="#" method="GET">
                        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
                            <div class="fs-1 mb-2">🆘</div>
                            <h4 class="fw-bold text-dark">Support</h4>
                            <p class="text-muted small">Assistance et aide</p>
                        </button>
                    </form>
                </div>

            @elseif(auth()->user()->role === 'admin')

                {{-- Gérer Logements --}}
                <div class="col-md-4 mb-4">
                    <form action="{{ route('admin.demandes.index') }}" method="GET">
                        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
                            <div class="fs-1 mb-2">🧩</div>
                            <h4 class="fw-bold text-dark">Logements</h4>
                            <p class="text-muted small">Demandes & Affectations</p>
                        </button>
                    </form>
                </div>

                {{-- Gérer Paiements --}}
                <div class="col-md-4 mb-4">
                    <form action="{{ route('admin.paiements.index') }}" method="GET">
                        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
                            <div class="fs-1 mb-2">💳</div>
                            <h4 class="fw-bold text-dark">Paiements</h4>
                            <p class="text-muted small">Suivi des paiements</p>
                        </button>
                    </form>
                </div>

                {{-- Gérer Périodes --}}
                <div class="col-md-4 mb-4">
                    <form action="{{ route('admin.periodes.index') }}" method="GET">
                        <button type="submit" class="dashboard-btn w-100 h-100 bg-white border rounded p-4 shadow text-center">
                            <div class="fs-1 mb-2">📅</div>
                            <h4 class="fw-bold text-dark">Périodes</h4>
                            <p class="text-muted small">Demandes & actualités</p>
                        </button>
                    </form>
                </div>

            @endif

        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
