<h1>Create Service</h1>

<form action="{{ route('services.store') }}" method="POST">
    @csrf

    <label>Name:</label>
    <input type="text" name="name" required>
    <br><br>

    <label>Description:</label>
    <input type="text" name="description">
    <br><br>

    <button type="submit">Save</button>
</form>

<a href="{{ route('services.index') }}">Back</a>
