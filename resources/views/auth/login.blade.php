<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Authentification - MGPAP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #0f9d58 50%, #ffffff 50%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            width: 1000px;
            max-width: 100%;
        }

        .left-side {
            background: #0f9d58;
            color: white;
            text-align: center;
            padding: 40px;
        }

        .left-side img {
            width: 200px;
            margin-bottom: 20px;
        }

        .right-side {
            padding: 40px;
        }

        .nav-tabs .nav-link.active {
            background: #0f9d58;
            color: white;
        }

        .btn-custom {
            background: #0f9d58;
            border: none;
            border-radius: 25px;
        }

        @media (max-width: 768px) {
            body { background: #0f9d58; }
            .left-side { display: none; }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row auth-container">

        <!-- LEFT -->
        <div class="col-md-6 left-side d-flex flex-column justify-content-center align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <h4>Gestion des Flux Médicaux</h4>
        </div>

        <!-- RIGHT -->
        <div class="col-md-6 right-side">

            <!-- Tabs -->
            <ul class="nav nav-tabs mb-4" id="authTabs">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#loginTab">Login</button>
                </li>
            </ul>

            <div class="tab-content">

                <!-- LOGIN -->
                <div class="tab-pane fade show active" id="loginTab">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom text-white">Login</button>
                        </div>
                    </form>
                </div>
             </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
