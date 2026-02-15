<h2>Users List</h2>

<a href="{{ route('users.create') }}">Add User</a>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Service</th>
    <th>Role</th>
</tr>

@foreach($users as $user)
<tr>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>{{ $user->service->name ?? '-' }}</td>
    <td>{{ $user->role }}</td>
</tr>
@endforeach
</table>
