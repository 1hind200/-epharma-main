<h2>📦 Commandes à traiter</h2>

@foreach($pendingOrders as $order)
<div style="border:1px solid #ccc; margin:15px; padding:15px;">
    <h3>Commande #{{ $order->id }}</h3>

    <p><strong>Client:</strong> {{ $order->user->name }}</p>
    <p><strong>Téléphone:</strong> {{ $order->user->phone }}</p>
    <p><strong>Adresse:</strong> {{ $order->user->address }}</p>

    <hr>

    <p><strong>Médicament:</strong> {{ $order->medication->name }}</p>
    <p><strong>Quantité:</strong> {{ $order->quantity }}</p>
    <p><strong>Total:</strong> {{ $order->total_price }} DH</p>

    <hr>

    <form method="POST" action="{{ route('pharmacy.confirm', $order->id) }}">
        @csrf
        <button type="submit">Confirmer</button>
    </form>

    <form method="POST" action="{{ route('pharmacy.cancel', $order->id) }}">
        @csrf
        <button style="background:red;color:white;">❌ Annuler</button>
    </form>
</div>
@endforeach

<hr>

<button onclick="toggleHistory()" id="btnHistory">
    📜 Voir Historique
</button>

<div id="historySection" style="display:none;">

@if($historyOrders->isEmpty())
    <p>Aucune commande dans l'historique</p>
@endif

@foreach($historyOrders as $order)
<div style="border:1px solid #ccc; margin:10px; padding:10px;">
    <p><strong>ID:</strong> {{ $order->id }}</p>
    <p><strong>Client:</strong> {{ $order->user->name }}</p>
    <p><strong>Médicament:</strong> {{ $order->medication->name }}</p>

    <p>
        @if($order->status == 'ready')
            ✅ Confirmée
        @elseif($order->status == 'cancelled')
            ❌ Annulée
        @endif
    </p>
</div>
@endforeach

<script>
function toggleHistory() {
    let section = document.getElementById("historySection");
    let btn = document.getElementById("btnHistory");

    if (section.style.display === "none") {
        section.style.display = "block";
        btn.innerText = "❌ Cacher Historique";
    } else {
        section.style.display = "none";
        btn.innerText = "📜 Voir Historique";
    }
}
</script>