<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

  :root {
    --bg-page      : #ddeef8;
    --bg-card      : #ffffff;
    --primary      : #1a7fcf;
    --primary-dark : #155fa0;
    --primary-light: #e8f4fd;
    --text-dark    : #0f2744;
    --text-body    : #4a6080;
    --text-muted   : #8aa0b8;
    --border       : #cfe2f3;
    --radius-card  : 18px;
    --radius-btn   : 10px;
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

  /* ── Wrapper ── */
  .orders-wrapper {
    max-width     : 740px;
    margin        : 0 auto;
    display       : flex;
    flex-direction: column;
    gap           : 24px;
  }

  /* ── Page title ── */
  .page-title {
    font-size    : clamp(1.6rem, 3vw, 2.1rem);
    font-weight  : 700;
    color        : var(--text-dark);
    text-align   : center;
    letter-spacing: -.02em;
  }
  .page-title span { color: var(--primary); }

  /* ── Section label ── */
  .section-label {
    font-size    : .78rem;
    font-weight  : 700;
    text-transform: uppercase;
    letter-spacing: .12em;
    color        : var(--primary);
    margin-bottom: 4px;
  }

  /* ── Divider ── */
  .divider {
    border    : none;
    border-top: 1.5px solid var(--border);
  }

  /* ── Alert success ── */
  .alert-success {
    display      : flex;
    align-items  : center;
    gap          : 10px;
    background   : #e6f7ee;
    color        : #1a7a3f;
    border       : 1px solid #a3d9b8;
    border-radius: var(--radius-btn);
    padding      : 12px 18px;
    font-size    : .93rem;
    font-weight  : 500;
    animation    : fadeIn .3s ease;
  }
  .alert-success::before {
    content       : '✓';
    display       : inline-flex;
    align-items   : center;
    justify-content: center;
    width         : 22px; height: 22px;
    background    : #1a7a3f;
    color         : #fff;
    border-radius : 50%;
    font-size     : .75rem;
    flex-shrink   : 0;
  }

  /* ── Order card ── */
  .order-card {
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
  .order-card::before {
    content   : '';
    position  : absolute;
    top: 0; left: 0; right: 0;
    height    : 4px;
    background: linear-gradient(90deg, var(--primary), #38bdf8);
    opacity   : 0;
    transition: opacity var(--transition);
  }
  .order-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); border-color: var(--primary); }
  .order-card:hover::before { opacity: 1; }

  /* history card slight tint */
  .order-card.history {
    background: #f7fbff;
    border-color: #d8eaf7;
  }
  .order-card.history::before { background: linear-gradient(90deg, #8aa0b8, #cfe2f3); }

  /* ── Icon badge ── */
  .order-icon {
    width: 46px; height: 46px;
    border-radius: 13px;
    background   : var(--primary-light);
    display      : flex;
    align-items  : center;
    justify-content: center;
    font-size    : 1.3rem;
    flex-shrink  : 0;
  }
  .order-card.history .order-icon { background: #edf4fa; }

  /* ── Card body ── */
  .order-body { flex-grow: 1; min-width: 0; }

  .order-name {
    font-size    : 1rem;
    font-weight  : 700;
    color        : var(--text-dark);
    margin-bottom: 8px;
    white-space  : nowrap;
    overflow     : hidden;
    text-overflow: ellipsis;
  }

  .order-meta {
    display  : flex;
    flex-wrap: wrap;
    gap      : 8px;
  }

  .meta-pill {
    display      : inline-flex;
    align-items  : center;
    gap          : 4px;
    background   : var(--primary-light);
    color        : var(--text-body);
    border-radius: 20px;
    padding      : 4px 11px;
    font-size    : .81rem;
    font-weight  : 500;
    border       : 1px solid var(--border);
  }

  /* ── Status badge ── */
  .status-badge {
    display      : inline-flex;
    align-items  : center;
    gap          : 5px;
    border-radius: 20px;
    padding      : 4px 12px;
    font-size    : .81rem;
    font-weight  : 600;
    white-space  : nowrap;
    flex-shrink  : 0;
  }
  .status-badge::before {
    content: ''; display: block;
    width: 7px; height: 7px;
    border-radius: 50%;
  }
  .status-pending   { background:#fff8e1; color:#b45309; border:1px solid #fde68a; }
  .status-pending::before   { background:#f59e0b; }
  .status-confirmed { background:#e6f7ee; color:#1a7a3f; border:1px solid #a3d9b8; }
  .status-confirmed::before { background:#22c55e; }
  .status-delivered { background:#e8f4fd; color:var(--primary); border:1px solid var(--border); }
  .status-delivered::before { background:var(--primary); }
  .status-cancelled { background:#fff0f0; color:#c0392b; border:1px solid #f5b7b1; }
  .status-cancelled::before { background:#ef4444; }
  .status-default   { background:var(--primary-light); color:var(--text-body); border:1px solid var(--border); }
  .status-default::before   { background:var(--text-muted); }

  /* ── Qty controls ── */
  .qty-controls {
    display    : flex;
    align-items: center;
    gap        : 6px;
    flex-shrink: 0;
  }

  .qty-btn {
    width        : 34px; height: 34px;
    border-radius: 50%;
    border       : none;
    display      : flex;
    align-items  : center;
    justify-content: center;
    font-size    : 1.1rem;
    font-weight  : 700;
    cursor       : pointer;
    transition   : transform var(--transition), box-shadow var(--transition);
    flex-shrink  : 0;
  }
  .qty-btn:hover { transform: scale(1.12); box-shadow: 0 2px 8px rgba(0,0,0,.15); }
  .qty-btn:active { transform: scale(.97); }

  .btn-increase { background: #22c55e; color: #fff; }
  .btn-decrease { background: #f59e0b; color: #fff; }

  .btn-delete {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    padding        : 7px 14px;
    background     : #fff0f0;
    color          : #c0392b;
    border         : 1.5px solid #f5b7b1;
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : .82rem;
    font-weight    : 600;
    cursor         : pointer;
    transition     : background var(--transition), transform var(--transition);
    flex-shrink    : 0;
  }
  .btn-delete:hover { background: #ffe0e0; transform: scale(1.04); }

  /* ── Pay button ── */
  .btn-pay {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 9px;
    width          : 100%;
    padding        : 15px 24px;
    background     : var(--primary);
    color          : #fff;
    border         : none;
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : 1.05rem;
    font-weight    : 700;
    cursor         : pointer;
    text-decoration: none;
    transition     : background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow     : 0 3px 14px rgba(26,127,207,.30);
    letter-spacing : .01em;
  }
  .btn-pay:hover {
    background: var(--primary-dark);
    box-shadow: 0 6px 22px rgba(26,127,207,.40);
    transform : translateY(-2px);
  }
  .btn-pay:active { transform: translateY(0); }

  /* ── Empty state ── */
  .empty-state {
    display       : flex;
    flex-direction: column;
    align-items   : center;
    gap           : 10px;
    padding       : 40px 24px;
    background    : var(--bg-card);
    border        : 1.5px solid var(--border);
    border-radius : var(--radius-card);
    box-shadow    : var(--shadow-card);
    color         : var(--text-muted);
    font-size     : .95rem;
    font-weight   : 500;
  }
  .empty-state .empty-icon { font-size: 2rem; opacity: .5; }

  /* ── Animations ── */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 560px) {
    .order-card { flex-wrap: wrap; }
    .qty-controls { width: 100%; justify-content: flex-end; }
    body { padding: 32px 14px 60px; }
  }
</style>

<div class="orders-wrapper">

  <h1 class="page-title">Mes <span>commandes</span></h1>

  {{-- ── Success alert ── --}}
  @if(session('success'))
    <div class="alert-success" id="msg" style="color: green;">
      {{ session('success') }}
    </div>
    <script>setTimeout(() => { document.getElementById('msg').style.display='none'; }, 3000);</script>
  @endif

  {{-- ════════════════════════════════════════════
       PANIER
  ════════════════════════════════════════════ --}}
  <p class="section-label">🛒 Panier</p>

  @forelse($pending as $order)
    <div class="order-card" style="border:1px solid #ccc; margin:10px; padding:10px;">

      <div class="order-icon">💊</div>

      <div class="order-body">
        <div class="order-name">{{ $order->medication->name }}</div>
        <div class="order-meta">
          <span class="meta-pill">{{ $order->medication->price }} DH / unité</span>
          <span class="meta-pill">Qté : {{ $order->quantity }}</span>
          <span class="meta-pill" style="font-weight:700; color:var(--primary);">{{ $order->total_price }} DH</span>
        </div>
      </div>

      <div class="qty-controls">
        <button class="qty-btn btn-increase" type="button" onclick="updateQty({{ $order->id }}, 'increase')">+</button>
        <button class="qty-btn btn-decrease" type="button" onclick="updateQty({{ $order->id }}, 'decrease')">−</button>
        <form action="{{ route('orders.destroy', $order->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button class="btn-delete">Supprimer</button>
        </form>
      </div>

    </div>
  @empty
    <div class="empty-state">
      <div class="empty-icon">🛒</div>
      <p>Aucun produit dans le panier</p>
    </div>
  @endforelse

  <hr class="divider">

  {{-- ── Pay button ── --}}
  <a href="{{ route('checkout.page') }}" class="btn-pay">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
    💳 Payer maintenant
  </a>

  <hr class="divider">



  {{-- ════════════════════════════════════════════
       HISTORIQUE
  ════════════════════════════════════════════ --}}
  <p class="section-label">📦 Historique</p>

  @forelse($paid as $order)
    @php
      $statusClass = match(strtolower($order->status ?? '')) {
        'en attente', 'pending'   => 'status-pending',
        'confirmé',   'confirmed' => 'status-confirmed',
        'livré',      'delivered' => 'status-delivered',
        'annulé',     'cancelled' => 'status-cancelled',
        default                   => 'status-default',
      };
    @endphp
<p>
<strong>Statut:</strong>

@if($order->status == 'cancelled')
    ❌ Annulée

@elseif($order->delivery && $order->delivery->status == 'delivered')
    ✅ Livrée

@elseif($order->delivery && $order->delivery->status == 'en_route')
    🚚 En cours de livraison

@elseif($order->delivery && $order->delivery->status == 'accepted')
    📦 Prise par livreur

@elseif($order->status == 'ready')
    📦 Confirmée par pharmacie

@elseif($order->status == 'paid')
    🕐 En attente de confirmation

@endif
</p>
    <div class="order-card history" style="border:1px solid #aaa; margin:10px; padding:10px; background:#f9f9f9;">

      <div class="order-icon">📦</div>

      <div class="order-body">
        <div class="order-name">{{ $order->medication->name }}</div>
        <div class="order-meta">
          <span class="meta-pill">Qté : {{ $order->quantity }}</span>
          <span class="meta-pill">{{ $order->total_price }} DH</span>
        </div>
      </div>

      <span class="status-badge {{ $statusClass }}">{{ $order->status }}</span>

    </div>
  @empty
    <div class="empty-state">
      <div class="empty-icon">📦</div>
      <p>Aucune commande passée</p>
    </div>
  @endforelse

</div>

<script>
function updateQty(id, action) {
    fetch('/orders/' + id + '/quantity', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: action })
    })
    .then(response => {
        if (response.ok) { location.reload(); }
        else { alert('Erreur'); }
    })
    .catch(error => console.error(error));
}
</script>