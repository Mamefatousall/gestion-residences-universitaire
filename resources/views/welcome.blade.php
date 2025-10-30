<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Logement - Bienvenue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('/images/background.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            min-height: 100vh;
        }

        /* Overlay noir fin */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.71); /* noir plus prononcé */
            z-index: 0;
        }

        /* Empêche le contenu d'être caché sous l'overlay */
        main, nav, footer {
            position: relative;
            z-index: 1;
        }

        /* Navbar noire semi-transparente */
        .navbar {
            background-color: rgba(0, 0, 0, 0.5) !important;
        }

        .navbar-brand, .navbar a {
            color: #fff !important;
        }

        .glow-btn {
    position: relative;
    display: inline-block;
    padding: 12px 24px;
    color: #fff;
    font-weight: bold;
    text-transform: uppercase;
    background: #000; /* couleur de fond pour contraste */
    border: none;
    border-radius: 8px;
    cursor: pointer;
    z-index: 1;
    overflow: hidden;
    transition: 0.3s;
    box-shadow: 0 0 10px rgba(0, 255, 100, 0.4);
}

.glow-btn::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(90deg, #00ff88, #00bfff, #ff00ff);
    z-index: -1;
    filter: blur(8px);
    border-radius: 10px;
    animation: pulse 4s linear infinite;
}

.glow-btn:hover {
    background: linear-gradient(90deg, #00ff88, #00bfff, #ff00ff);
    color: black;
    box-shadow: 0 0 20px #00ff88, 0 0 40px #00bfff, 0 0 60px #ff00ff;
    transform: scale(1.05);
}

@keyframes pulse {
    0% {
        filter: blur(8px);
    }
    50% {
        filter: blur(12px);
    }
    100% {
        filter: blur(8px);
    }
}


.animated-text {
    font-weight: 600;
    background: linear-gradient(90deg, #00ff88, #00bfff, #ff00ff);
    background-size: 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: fadeIn 2s ease-in forwards, gradientMove 6s infinite linear;
    opacity: 0;
}

@keyframes gradientMove {
    0% {
        background-position: 0% 50%;
    }
    100% {
        background-position: 200% 50%;
    }
}

@keyframes fadeIn {
    to {
        opacity: 1;
    }
}



    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
              <img src="/images/ucad-logo.png" alt="UCAD Logo" style="height: 40px; margin-right: 10px;">
              Mon Logement
           </a>
    </nav>

    <main class="container text-center my-5 text-white">
        <h1 class="display-5 fw-bold mb-3 animated-text">
    Bienvenue sur la plateforme de gestion des logements universitaires
</h1>

<p class="lead mb-4 animated-text">
    Une solution numérique dédiée à la gestion automatisée des résidences universitaires pour les étudiants de l'UCAD.
</p>

        <div class="d-flex justify-content-center gap-3">
           <a href="{{ route('register') }}" class="glow-btn">Créer un compte</a>
           <a href="{{ route('login') }}" class="glow-btn">Se connecter</a>
       </div>

    </main>

    <footer class="bg-dark bg-opacity-50 py-4 text-center text-light small border-top mt-5">
        © {{ date('Y') }} UCAD - Tous droits réservés.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
