<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

  :root {
    --bg-page      : #ddeef8;
    --bg-card      : #ffffff;
    --primary      : #1a7fcf;
    --primary-light: #e8f4fd;
    --text-dark    : #0f2744;
    --text-body    : #4a6080;
    --text-muted   : #8aa0b8;
    --border       : #cfe2f3;
    --radius-card  : 18px;
    --shadow-card  : 0 4px 24px rgba(26,127,207,.10);
    --shadow-hover : 0 8px 32px rgba(26,127,207,.18);
    --font         : 'DM Sans', sans-serif;
    --transition   : .22s cubic-bezier(.4,0,.2,1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: var(--font);
    background : var(--bg-page);
    color      : var(--text-dark);
    min-height : 100vh;
    padding    : 48px 20px 80px;
  }

  .deliveries-wrapper {
    max-width     : 720px;
    margin        : 0 auto;
    display       : flex;
    flex-direction: column;
    gap           : 20px;
  }

  /* ── Title ── */
  .page-title {
    font-size    : clamp(1.6rem, 3vw, 2.1rem);
    font-weight  : 700;
    color        : var(--text-dark);
    text-align   : center;
    letter-spacing: -.02em;
  }
  .page-title span { color: var(--primary); }

  /* ── Delivery card ── */
  .delivery-card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 22px 26px;
    box-shadow   : var(--shadow-card);
    display      : flex;
    align-items  : center;
    gap          : 18px;
    transition   : transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    animation    : fadeIn .35s ease both;
    position     : relative;
    overflow     : hidden;
  }
  .delivery-card::before {
    content   : '';
    position  : absolute;
    top: 0; left: 0; right: 0;
    height    : 4px;
    opacity   : 0;
    transition: opacity var(--transition);
  }
  .delivery-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); border-color: var(--primary); }
  .delivery-card:hover::before { opacity: 1; }

  /* top border colour per status */
  .delivery-card.accepted::before  { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
  .delivery-card.en_route::before  { background: linear-gradient(90deg, #1a7fcf, #38bdf8); }
  .delivery-card.delivered::before { background: linear-gradient(90deg, #22c55e, #4ade80); }
  .delivery-card.refused::before   { background: linear-gradient(90deg, #ef4444, #f87171); }

  /* ── Icon badge ── */
  .delivery-icon {
    width: 50px; height: 50px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; flex-shrink: 0;
  }
  .icon-accepted  { background: #fff8e1; }
  .icon-en_route  { background: var(--primary-light); }
  .icon-delivered { background: #d1fae5; }
  .icon-refused   { background: #fff0f0; }

  /* ── Card body ── */
  .delivery-body { flex-grow: 1; min-width: 0; }

  .delivery-med {
    font-size: 1rem; font-weight: 700;
    color: var(--text-dark); margin-bottom: 5px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .delivery-client {
    display: flex; align-items: center; gap: 5px;
    font-size: .85rem; color: var(--text-muted); font-weight: 500;
  }
  .delivery-client svg { width: 13px; height: 13px; stroke: var(--text-muted); }

  /* ── Status badge ── */
  .status-badge {
    display: inline-flex; align-items: center; gap: 6px;
    border-radius: 20px; padding: 6px 14px;
    font-size: .82rem; font-weight: 700;
    white-space: nowrap; flex-shrink: 0;
  }
  .status-badge::before {
    content: ''; display: block;
    width: 8px; height: 8px; border-radius: 50%;
  }

  .badge-accepted  { background:#fff8e1; color:#b45309; border:1.5px solid #fde68a; }
  .badge-accepted::before  { background:#f59e0b; }
  .badge-en_route  { background:var(--primary-light); color:var(--primary); border:1.5px solid var(--border); }
  .badge-en_route::before  { background:var(--primary); animation: pulse 1.2s infinite; }
  .badge-delivered { background:#d1fae5; color:#15803d; border:1.5px solid #a3d9b8; }
  .badge-delivered::before { background:#22c55e; }
  .badge-refused   { background:#fff0f0; color:#c0392b; border:1.5px solid #f5b7b1; }
  .badge-refused::before   { background:#ef4444; }

  @keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:.5; transform:scale(1.3); }
  }

  /* ── Empty state ── */
  .empty-state {
    display: flex; flex-direction: column; align-items: center; gap: 10px;
    padding: 56px 24px;
    background: var(--bg-card); border: 1.5px solid var(--border);
    border-radius: var(--radius-card); box-shadow: var(--shadow-card);
    color: var(--text-muted); font-size: .95rem; font-weight: 500;
  }
  .empty-state .empty-icon { font-size: 2.2rem; opacity: .5; }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 520px) {
    .delivery-card { flex-wrap: wrap; }
    .status-badge  { align-self: flex-start; }
  }
</style>



<div class="deliveries-wrapper">

  <h1 class="page-title">Statut de vos <span>livraisons</span></h1>
 
  @php
$active = $myDeliveries->whereIn('status', ['accepted', 'en_route']);
$history = $myDeliveries->where('status', 'delivered');
@endphp

  <h2 style="margin-top:20px;">🚚 Livraisons en cours</h2>

@forelse($active as $delivery)

  @php
    $status = $delivery->status;
    $labelMap = [
      'accepted'  => 'Accepté',
      'en_route'  => 'En cours',
    ];
    $iconMap = [
      'accepted'  => '🟡',
      'en_route'  => '🚚',
    ];
    $label = $labelMap[$status] ?? ucfirst($status);
    $icon  = $iconMap[$status]  ?? '📦';
  @endphp


  <div class="delivery-card {{ $status }}" style="margin:10px; padding:10px;">
    <div class="delivery-icon icon-{{ $status }}">{{ $icon }}</div>

    <div class="delivery-body">
      <div class="delivery-med">{{ $delivery->order->medication->name }}</div>
      <div>{{ $delivery->order->user->name }}</div>
    </div>

    <span class="status-badge badge-{{ $status }}">{{ $label }}</span>


<p style="color:red;">
   
</p>


<div style="margin-top:10px;">

@if($status == 'accepted')
   <form action="{{ route('delivery.start', $delivery->id) }}" method="POST">
        @csrf
        <button style="background:orange;color:white;padding:5px 10px;">
            🚚 Démarrer
        </button>
    </form>
@endif

@if($status == 'en_route')
   <form action="{{ route('delivery.done', $delivery->id) }}" method="POST">
        @csrf
        <button style="background:green;color:white;padding:5px 10px;">
            📦 Livré
        </button>
    </form>
@endif

</div>

</div>
@empty
  <p>Aucune livraison en cours</p>
@endforelse



<button onclick="toggleHistory()" 
        style="margin-top:20px;padding:10px 15px;background:#333;color:white;border:none;border-radius:8px;">
    📦 Voir historique
</button>

<div id="historySection" style="display:none;">

@forelse($history as $delivery)

  <div class="delivery-card delivered" style="margin:10px; padding:10px;">
    <div class="delivery-icon icon-delivered">✅</div>

    <div class="delivery-body">
      <div class="delivery-med">{{ $delivery->order->medication->name }}</div>
      <div>{{ $delivery->order->user->name }}</div>
    </div>

    <span class="status-badge badge-delivered">Livré</span>
  </div>

@empty
  <p>Aucune livraison terminée</p>
@endforelse

</div>

<script>
function toggleHistory() {
    var section = document.getElementById("historySection");

    if (section.style.display === "none") {
        section.style.display = "block";
    } else {
        section.style.display = "none";
    }
}
</script>