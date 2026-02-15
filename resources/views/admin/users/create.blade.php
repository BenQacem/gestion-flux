<h2>Create User</h2>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <select name="service_id" required>
        <option value="">Select Service</option>
        @foreach($services as $service)
            <option value="{{ $service->id }}">
                {{ $service->name }}
            </option>
        @endforeach
    </select><br><br>

    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <button type="submit">Create</button>
</form>
