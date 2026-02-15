<h1>Edit Service</h1>

<form action="{{ route('services.update', $service->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ $service->name }}" required>
    <br><br>

    <label>Description:</label>
    <input type="text" name="description" value="{{ $service->description }}">
    <br><br>

    <button type="submit">Update</button>
</form>

<a href="{{ route('services.index') }}">Back</a>
