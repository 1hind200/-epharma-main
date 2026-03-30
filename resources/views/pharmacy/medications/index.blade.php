<h2>Medications</h2>

<a href="{{ route('medications.create') }}">Add Medication</a>

@foreach($medications as $med)
    <p>
        {{ $med->name }} - {{ $med->price }} DH
        <a href="{{ route('medications.edit', $med->id) }}">Edit</a>

        <form method="POST" action="{{ route('medications.destroy', $med->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </p>
@endforeach