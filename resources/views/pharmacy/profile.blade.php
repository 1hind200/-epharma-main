<h2>Mes Informations Pharmacie</h2>

@if(session('success'))
<div style="background:lightgreen;padding:10px;">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('pharmacy.profile.update') }}">
    @csrf

    <input type="text" name="name" value="{{ $pharmacy->name ?? '' }}">
    <input type="text" name="address" value="{{ $pharmacy->address ?? '' }}">
    <input type="text" name="phone" value="{{ $pharmacy->phone ?? '' }}">

    <button type="submit">Enregistrer</button>
</form>