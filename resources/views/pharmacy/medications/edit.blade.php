<h2>Edit Medication</h2>

<form method="POST" action="{{ route('medications.update', $med->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $med->name }}"><br>
    <input type="text" name="price" value="{{ $med->price }}"><br>
    <input type="text" name="stock" value="{{ $med->stock }}"><br>

    <button type="submit">Update</button>
</form>