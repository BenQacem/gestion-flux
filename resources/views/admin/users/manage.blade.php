<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">User Management</h2>

    <div class="row">

        <!-- CREATE USER FORM -->
        <div class="col-md-4">
            <div class="card p-4">
               <h5 class="mb-3">Création utilisateur</h5>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="mb-2">
        <input type="text" name="name" class="form-control" placeholder="Nom" required>
    </div>

    <div class="mb-2">
        <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
    </div>

    <div class="mb-2">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="mb-2">
        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
    </div>

    <div class="mb-2">
        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmation mot de passe" required>
    </div>

    <div class="mb-2">
        <select name="service_id" class="form-control" required>
            <option value="">Service</option>
            @foreach($services as $service)
                <option value="{{ $service->id }}">
                    {{ $service->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <input type="text" name="code_esquif" class="form-control" placeholder="Code Esquif" required>
    </div>

    <button type="submit" class="btn btn-success w-100">
        Créer Utilisateur
    </button>
</form>
 
            </div>
        </div>

        <!-- USERS LIST -->
        <div class="col-md-8">
            <div class="card p-4">
                <h5>Users List</h5>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Service</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->service->name ?? '-' }}</td>
                                <td>{{ $user->role }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
        <h4 class="mt-5 mb-3">Edit / Delete Users</h4>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Service</th>
            <th>Role</th>
            <th>New Password</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

        @foreach($users as $user)
        <tr>
            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <td>
                    <input type="text" name="name" value="{{ $user->name }}" class="form-control">
                </td>

                <td>
                    <input type="email" name="email" value="{{ $user->email }}" class="form-control">
                </td>

                <td>
                    <select name="service_id" class="form-control">
                        @foreach($services as $service)
                            <option value="{{ $service->id }}"
                                {{ $user->service_id == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </td>

                <td>
                    <select name="role" class="form-control">
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </td>

                <td>
                    <input type="password" name="password" class="form-control" placeholder="New Password">
                </td>

                <td class="d-flex gap-2">

                    <button type="submit" class="btn btn-warning btn-sm">
                        Update
                    </button>
            </form>

                    <form method="POST" action="{{ route('users.destroy', $user->id) }}">
                        @csrf
                        @method('DELETE')

                        @if($user->id !== auth()->id())
                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        @endif
                    </form>

                </td>
        </tr>
        @endforeach

    </tbody>
</table>

    </div>

</div>

</body>
</html>
