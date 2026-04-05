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
<style> @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap'); body { font-family: 'Inter', sans-serif; background: #eef6fc; padding: 40px 20px; } /* centrer proprement sans casser layout */ main { max-width: 900px; margin: auto; } h2 { font-size: 1.8rem; font-weight: 700; color: #0f2744; margin-bottom: 20px; } h3 { color: #1a7fcf; margin-bottom: 10px; } div[style*="border:1px solid #ccc"] { background: #ffffff !important; border: 1px solid #d0e6f5 !important; border-radius: 16px !important; box-shadow: 0 6px 25px rgba(26,127,207,0.12); transition: 0.2s; } div[style*="border:1px solid #ccc"]:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(26,127,207,0.18); } p { color: #4a6080; font-size: 0.9rem; line-height: 1.5; } strong { color: #0f2744; } hr { border: none; height: 1px; background: #e2eef8; margin: 12px 0; } form { display: inline-block; margin-right: 10px; } button { padding: 8px 14px; border-radius: 10px; border: none; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: 0.2s; } button:not([style]) { background: #e8f4fd; color: #1a7fcf; } button:not([style]):hover { background: #d0e9f8; } button[style] { background: #fee2e2 !important; color: #dc2626 !important; } button[style]:hover { background: #fecaca !important; } #btnHistory { margin-top: 20px; padding: 10px 16px; background: #1a7fcf; color: white; border-radius: 10px; border: none; cursor: pointer; font-weight: 600; } #btnHistory:hover { background: #155fa0; } #historySection div[style*="border:1px solid"] { background: #f5faff !important; border: 1px solid #d0e6f5 !important; border-radius: 14px !important; } </style>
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