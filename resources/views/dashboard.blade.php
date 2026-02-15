<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - MGPAP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .navbar {
            background: #0f9d58;
        }

        .navbar-brand {
            color: white;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .btn-custom {
            background: #0f9d58;
            border: none;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand">MGPAP Dashboard</a>
        <div class="d-flex">
            <span class="text-white me-3">
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <div class="row g-4">

        <!-- SERVICES -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5>Services</h5>
                <a href="/services" class="btn btn-success mt-3">
                    Manage Services
                </a>
            </div>
        </div>

        <!-- DOSSIERS -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5>Dossiers</h5>
                <a href="/dossiers" class="btn btn-success mt-3">
                    Manage Dossiers
                </a>
            </div>
        </div>

        <!-- USERS (ADMIN ONLY) -->
        @if(Auth::user()->role === 'admin')
        <div class="col-md-4">
            <div class="card p-4 border-danger">
                <h5>User Management</h5>
                <a href="/admin/users" class="btn btn-danger mt-3">
                    Manage Users
                </a>
            </div>
        </div>
        @endif

    </div>

</div>

</body>
</html>
