<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MGPAP - Gestion des Flux Médicaux</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        .hero {
            height: 100vh;
            background: linear-gradient(-45deg, #0f9d58, #16c172, #0c7c45, #1dd1a1);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero-content {
            max-width: 700px;
        }

        .hero img {
            width: 180px;
            margin-bottom: 30px;
        }

        .btn-start {
            background: white;
            color: #0f9d58;
            border-radius: 30px;
            padding: 12px 35px;
            font-weight: bold;
            border: none;
            transition: 0.3s;
        }

        .btn-start:hover {
            background: #f4f4f4;
            transform: scale(1.05);
        }

        .features {
            padding: 80px 0;
            background: #f4f6f9;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content animate__animated animate__fadeInDown">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
        <h1 class="mb-4">Gestion des Flux Médicaux</h1>
        <p class="mb-4">
            Plateforme moderne pour gérer les dossiers médicaux,
            suivre les bordereaux et sécuriser les échanges entre services.
        </p>

        <a href="/login" class="btn btn-start">
            START
        </a>
    </div>
</section>

<!-- FEATURES -->
<section class="features text-center">
    <div class="container">
        <h2 class="mb-5">Fonctionnalités Principales</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <h5>Gestion des Services</h5>
                    <p>Organisation des utilisateurs par service pour une meilleure gestion interne.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <h5>Suivi des Dossiers</h5>
                    <p>Création, modification et suivi des dossiers médicaux en temps réel.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <h5>Sécurité & Authentification</h5>
                    <p>Connexion sécurisée avec gestion des rôles Admin & Utilisateurs.</p>
                </div>
            </div>

        </div>
    </div>
</section>

</body>
</html>
