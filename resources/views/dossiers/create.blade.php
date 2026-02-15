<h1>Create Dossier</h1>

<form action="{{ route('dossiers.store') }}" method="POST">
    @csrf

    <label>Reference:</label>
    <input type="text" name="reference" required>
    <br><br>

    <label>Patient Name:</label>
    <input type="text" name="patient_name" required>
    <br><br>

    <label>Date of Birth:</label>
    <input type="date" name="date_of_birth">
    <br><br>

    <button type="submit">Save</button>
</form>

<a href="{{ route('dossiers.index') }}">Back</a>
