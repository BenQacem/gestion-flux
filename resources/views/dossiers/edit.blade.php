<h1>Edit Dossier</h1>

<form action="{{ route('dossiers.update', $dossier->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Reference:</label>
    <input type="text" name="reference" value="{{ $dossier->reference }}" required>
    <br><br>

    <label>Patient Name:</label>
    <input type="text" name="patient_name" value="{{ $dossier->patient_name }}" required>
    <br><br>

    <label>Date of Birth:</label>
    <input type="date" name="date_of_birth" value="{{ $dossier->date_of_birth }}">
    <br><br>
    <label>Status:</label>
<select name="status">
    <option value="en_attente">En attente</option>
    <option value="valide">Validé</option>
    <option value="refuse">Refusé</option>
</select>
    <button type="submit">Update</button>
</form>

<a href="{{ route('dossiers.index') }}">Back</a>
