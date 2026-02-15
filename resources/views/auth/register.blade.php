<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Register - MGPAP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animate -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            background: linear-gradient(to right, #0f9d58 50%, #ffffff 50%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-container {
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
            padding: 50px;
        }

        .btn-custom {
            background: #0f9d58;
            border: none;
            border-radius: 30px;
            padding: 10px;
        }

        .btn-custom:hover {
            background: #0c7c45;
        }

        @media (max-width: 768px) {
            body {
                background: #0f9d58;
            }
            .left-side {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row register-container animate__animated animate__fadeInUp">

        <!-- LEFT -->
        <div class="col-md-6 left-side d-flex flex-column justify-content-center align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="animate__animated animate__zoomIn">
            <h4>Créer un Compte</h4>
        </div>

        <!-- RIGHT -->
        <div class="col-md-6 right-side">
            <h3 class="mb-4 text-center">REGISTER</h3>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Nom complet" required>
                </div>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <div class="mb-3">
                    <select name="service_id" class="form-control" required>
                        <option value="">Choisir Service</option>
                        @foreach(\App\Models\Service::all() as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                </div>

                <div class="mb-3">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmer mot de passe" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom text-white">
                        REGISTER
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>
