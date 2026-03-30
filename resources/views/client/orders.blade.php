<h1>Mes commandes</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<!-- 🛒 PANIER -->
<h2>🛒 Panier</h2>

@forelse($pending as $order)
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <h3>{{ $order->medication->name }}</h3>
        <p>Prix: {{ $order->medication->price }} DH</p>
        <p>Quantité: {{ $order->quantity }}</p>
        <p>Total: {{ $order->total_price }} DH</p>

        <!-- ➕ -->
        <button type="button" onclick="updateQty({{ $order->id}}, 'increase')">+</button>
            @csrf
            <input type="hidden" name="action" value="increase">
           

        <!-- ➖ -->
        <button type="button" onclick="updateQty({{ $order->id }}, 'decrease')">-</button>
            @csrf
            <input type="hidden" name="action" value="decrease">
            
        

        <!-- ❌ -->
        <form action="{{ route('orders.destroy', $order->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Supprimer</button>
        </form>
    </div>
@empty
    <p>Aucun produit dans le panier</p>
@endforelse

<hr>

<!-- 💳 PAYMENT -->
<form action="{{ route('orders.checkout') }}" method="POST">
    @csrf
    <button style="background:green;color:white;padding:10px;">
        💳 Payer
    </button>
</form>

<hr>

<!-- 📦 HISTORIQUE -->
<h2>📦 Historique</h2>

@forelse($paid as $order)
    <div style="border:1px solid #aaa; margin:10px; padding:10px; background:#f9f9f9;">
        <h3>{{ $order->medication->name }}</h3>
        <p>Quantité: {{ $order->quantity }}</p>
        <p>Total: {{ $order->total_price }} DH</p>
        <p>Status: {{ $order->status }}</p>
    </div>
@empty
    <p>Aucune commande passée</p>
@endforelse
<script>
function updateQty(id, action) {
    fetch('/orders/' + id + '/quantity', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            action: action
        })
    })
    .then(response => {
        if (response.ok) {
            location.reload(); // keep this for now (IMPORTANT)
        } else {
            alert('Erreur');
        }
    })
    .catch(error => console.error(error));
}
</script>