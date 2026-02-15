<h1>Dossiers</h1>

<a href="{{ route('dossiers.create') }}">Add New Dossier</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Reference</th>
        <th>Patient</th>
        <th>Status</th>
        <th>Actions</th>
        <th>Service</th>
    </tr>

    @foreach($dossiers as $dossier)
        <tr>
            <td>{{ $dossier->id }}</td>
            <td>{{ $dossier->reference }}</td>
            <td>{{ $dossier->patient_name }}</td>
            <td>{{ $dossier->status }}</td>
            <td>{{ $dossier->service->name }}</td>
            <td>
                <a href="{{ route('dossiers.edit', $dossier->id) }}">Edit</a>

                <form action="{{ route('dossiers.destroy', $dossier->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
