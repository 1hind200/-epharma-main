<h2>Catalogue des médicaments</h2>

@foreach($medications as $med)
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <h3>{{ $med->name }}</h3>
        <p>{{ $med->description }}</p>
        <p>Prix: {{ $med->price }} DH</p>
        <p>Pharmacie: {{ $med->pharmacy->name }}</p>

        <form action="{{ route('orders.store') }}" method="POST">
    @csrf
    <input type="hidden" name="medication_id" value="{{ $med->id }}">
    <button type="submit">Commander</button>
</form>
    </div>
@endforeach