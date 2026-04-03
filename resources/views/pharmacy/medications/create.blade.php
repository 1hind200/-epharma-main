<h2>Add Medication</h2>

<form method="POST" action="{{ route('medications.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Name"><br>
    <input type="text" name="price" placeholder="Price"><br>
    <input type="text" name="stock" placeholder="Stock"><br>
    <input type="text" name="description" placeholder="description"><br>
    

    <button type="submit">Save</button>
</form>