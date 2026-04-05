<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

  :root {
    --primary      : #1a7fcf;
    --primary-dark : #155fa0;
    --primary-light: #e8f4fd;
    --bg           : #eef6fc;
    --card         : #ffffff;
    --text         : #0f2744;
    --muted        : #6b8aa8;
    --border       : #d0e6f5;
    --radius       : 14px;
    --font         : 'Inter', sans-serif;
    --transition   : .2s cubic-bezier(.4,0,.2,1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: var(--font);
    background  : var(--bg);
    color       : var(--text);
    min-height  : 100vh;
    padding     : 0 0 60px;
  }

  /* ── Wrapper ── */
  .orders-wrapper {
    max-width     : 700px;
    margin        : 0 auto;
    padding       : 36px 20px;
    display       : flex;
    flex-direction: column;
    gap           : 18px;
  }

  /* ── Page title ── */
  .page-title {
    font-size    : clamp(1.5rem, 3vw, 2rem);
    font-weight  : 700;
    color        : var(--text);
    text-align   : center;
    letter-spacing: -.02em;
    margin-bottom: 4px;
  }
  .page-title span { color: var(--primary); }

  /* ── Section label ── */
  .section-label {
    font-size    : .72rem;
    font-weight  : 700;
    text-transform: uppercase;
    letter-spacing: .12em;
    color        : var(--primary);
  }

  /* ── Divider ── */
  .divider { border: none; border-top: 1.5px solid var(--border); }

  /* ── Alert ── */
  .alert-success {
    display    : flex;
    align-items: center;
    gap        : 10px;
    background : #e6f7ee;
    color      : #1a7a3f;
    border     : 1px solid #a3d9b8;
    border-radius: 10px;
    padding    : 11px 16px;
    font-size  : .88rem;
    font-weight: 500;
    animation  : fadeIn .3s ease;
  }
  .alert-dot {
    width          : 20px;
    height         : 20px;
    border-radius  : 50%;
    background     : #1a7a3f;
    color          : #fff;
    display        : flex;
    align-items    : center;
    justify-content: center;
    font-size      : .7rem;
    flex-shrink    : 0;
  }

  /* ── Order card ── */
  .order-card {
    background   : var(--card);
    border       : 1px solid var(--border);
    border-radius: var(--radius);
    padding      : 18px 20px;
    display      : flex;
    align-items  : center;
    gap          : 16px;
    position     : relative;
    overflow     : hidden;
    transition   : transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    animation    : fadeIn .3s ease both;
  }
  .order-card::before {
    content   : '';
    position  : absolute;
    top: 0; left: 0; right: 0;
    height    : 3px;
    background: linear-gradient(90deg, var(--primary), #60baf5);
    opacity   : 0;
    transition: opacity var(--transition);
  }
  .order-card:hover {
    transform    : translateY(-3px);
    box-shadow   : 0 6px 24px rgba(26,127,207,.13);
    border-color : var(--primary);
  }
  .order-card:hover::before { opacity: 1; }
  .order-card.history { background: #f5faff; }

  /* ── Icon badge ── */
  .order-icon {
    width          : 44px;
    height         : 44px;
    border-radius  : 11px;
    background     : var(--primary-light);
    border         : 1px solid var(--border);
    display        : flex;
    align-items    : center;
    justify-content: center;
    font-size      : 1.2rem;
    flex-shrink    : 0;
  }

  /* ── Card body ── */
  .order-body { flex: 1; min-width: 0; }
  .order-name {
    font-size    : .95rem;
    font-weight  : 600;
    color        : var(--text);
    margin-bottom: 7px;
    white-space  : nowrap;
    overflow     : hidden;
    text-overflow: ellipsis;
  }
  .order-meta { display: flex; flex-wrap: wrap; gap: 6px; }
  .meta-pill {
    display      : inline-flex;
    align-items  : center;
    background   : var(--primary-light);
    color        : var(--muted);
    border-radius: 20px;
    padding      : 3px 10px;
    font-size    : .77rem;
    font-weight  : 500;
    border       : 1px solid var(--border);
  }
  .meta-pill.total { color: var(--primary); font-weight: 700; }

  /* ── Status badge ── */
  .status-badge {
    display      : inline-flex;
    align-items  : center;
    gap          : 5px;
    border-radius: 20px;
    padding      : 4px 11px;
    font-size    : .77rem;
    font-weight  : 600;
    white-space  : nowrap;
    flex-shrink  : 0;
  }
  .status-badge::before { content:''; width:6px; height:6px; border-radius:50%; display:block; }
  .status-pending   { background:#fff8e1; color:#b45309; border:1px solid #fde68a; }
  .status-pending::before   { background:#f59e0b; }
  .status-confirmed { background:#e6f7ee; color:#1a7a3f; border:1px solid #a3d9b8; }
  .status-confirmed::before { background:#22c55e; }
  .status-delivered { background:var(--primary-light); color:var(--primary); border:1px solid var(--border); }
  .status-delivered::before { background:var(--primary); }
  .status-cancelled { background:#fff0f0; color:#c0392b; border:1px solid #f5b7b1; }
  .status-cancelled::before { background:#ef4444; }
  .status-default   { background:var(--primary-light); color:var(--muted); border:1px solid var(--border); }
  .status-default::before   { background:var(--muted); }

  /* ── Qty controls ── */
  .qty-controls { display:flex; align-items:center; gap:7px; flex-shrink:0; }
  .qty-btn {
    width          : 32px;
    height         : 32px;
    border-radius  : 50%;
    border         : none;
    display        : flex;
    align-items    : center;
    justify-content: center;
    font-size      : 1.05rem;
    font-weight    : 700;
    cursor         : pointer;
    transition     : transform var(--transition);
    flex-shrink    : 0;
  }
  .qty-btn:hover { transform: scale(1.12); }
  .btn-increase { background: #22c55e; color: #fff; }
  .btn-decrease { background: #f59e0b; color: #fff; }

  .btn-delete {
    display        : inline-flex;
    align-items    : center;
    padding        : 6px 13px;
    background     : #fff0f0;
    color          : #c0392b;
    border         : 1.5px solid #f5b7b1;
    border-radius  : 9px;
    font-family    : var(--font);
    font-size      : .78rem;
    font-weight    : 600;
    cursor         : pointer;
    transition     : background var(--transition);
    flex-shrink    : 0;
  }
  .btn-delete:hover { background: #ffe0e0; }

  /* ── Pay button ── */
  .btn-pay {
    display        : flex;
    align-items    : center;
    justify-content: center;
    gap            : 9px;
    width          : 100%;
    padding        : 15px 24px;
    background     : var(--primary);
    color          : #fff;
    border         : none;
    border-radius  : 11px;
    font-family    : var(--font);
    font-size      : 1rem;
    font-weight    : 700;
    cursor         : pointer;
    text-decoration: none;
    transition     : background var(--transition), transform var(--transition), box-shadow var(--transition);
    box-shadow     : 0 3px 16px rgba(26,127,207,.28);
  }
  .btn-pay:hover {
    background: var(--primary-dark);
    transform : translateY(-2px);
    box-shadow: 0 6px 22px rgba(26,127,207,.38);
  }

  /* ── Empty state ── */
  .empty-state {
    display       : flex;
    flex-direction: column;
    align-items   : center;
    gap           : 8px;
    padding       : 36px 20px;
    background    : var(--card);
    border        : 1px solid var(--border);
    border-radius : var(--radius);
    color         : var(--muted);
    font-size     : .9rem;
    font-weight   : 500;
  }
  .empty-icon { font-size: 1.8rem; opacity: .4; }

  /* ════════════════════════════════════
     BOUTON RÉCLAMATION
  ════════════════════════════════════ */
  .btn-reclamation {
    display        : inline-flex;
    align-items    : center;
    gap            : 6px;
    padding        : 7px 14px;
    margin-top     : 10px;
    background     : #fff8e1;
    color          : #b45309;
    border         : 1.5px solid #fde68a;
    border-radius  : 9px;
    font-family    : var(--font);
    font-size      : .8rem;
    font-weight    : 600;
    cursor         : pointer;
    transition     : background var(--transition), transform var(--transition);
  }
  .btn-reclamation:hover { background: #fef3c7; transform: scale(1.03); }

  /* ════════════════════════════════════
     COMPLAINT FORM PANEL
  ════════════════════════════════════ */
  .complaint-panel {
    display      : none;
    background   : var(--card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius);
    padding      : 20px 22px;
    margin-top   : 10px;
    animation    : fadeIn .25s ease both;
    box-shadow   : 0 4px 16px rgba(26,127,207,.08);
  }

  .complaint-header {
    display      : flex;
    align-items  : center;
    gap          : 10px;
    margin-bottom: 16px;
  }
  .complaint-header-icon {
    width          : 36px; height: 36px;
    border-radius  : 10px;
    background     : #fff8e1;
    display        : flex;
    align-items    : center;
    justify-content: center;
    font-size      : 1rem;
    flex-shrink    : 0;
  }
  .complaint-header-text {
    font-size  : .93rem;
    font-weight: 700;
    color      : var(--text);
  }
  .complaint-header-sub {
    font-size: .78rem;
    color    : var(--muted);
  }

  /* field label */
  .complaint-label {
    display      : block;
    font-size    : .77rem;
    font-weight  : 600;
    color        : var(--muted);
    text-transform: uppercase;
    letter-spacing: .07em;
    margin-bottom: 6px;
  }

  /* select */
  .complaint-select {
    width        : 100%;
    padding      : 10px 14px;
    border       : 1.5px solid var(--border);
    border-radius: 9px;
    background   : var(--bg);
    font-family  : var(--font);
    font-size    : .88rem;
    color        : var(--text);
    outline      : none;
    appearance   : none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%236b8aa8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
    cursor       : pointer;
    margin-bottom: 14px;
    transition   : border-color var(--transition), box-shadow var(--transition);
  }
  .complaint-select:focus {
    border-color: var(--primary);
    box-shadow  : 0 0 0 3px rgba(26,127,207,.12);
  }

  /* textarea */
  .complaint-textarea {
    width        : 100%;
    padding      : 12px 14px;
    border       : 1.5px solid var(--border);
    border-radius: 9px;
    background   : var(--bg);
    font-family  : var(--font);
    font-size    : .88rem;
    color        : var(--text);
    outline      : none;
    resize       : vertical;
    min-height   : 100px;
    line-height  : 1.55;
    margin-bottom: 16px;
    transition   : border-color var(--transition), box-shadow var(--transition);
  }
  .complaint-textarea::placeholder { color: var(--muted); }
  .complaint-textarea:focus {
    border-color: var(--primary);
    box-shadow  : 0 0 0 3px rgba(26,127,207,.12);
  }

  /* submit */
  .complaint-submit {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 7px;
    width          : 100%;
    padding        : 11px 18px;
    background     : var(--primary);
    color          : #fff;
    border         : none;
    border-radius  : 9px;
    font-family    : var(--font);
    font-size      : .9rem;
    font-weight    : 700;
    cursor         : pointer;
    transition     : background var(--transition), transform var(--transition), box-shadow var(--transition);
    box-shadow     : 0 2px 10px rgba(26,127,207,.22);
  }
  .complaint-submit:hover {
    background: var(--primary-dark);
    box-shadow: 0 4px 16px rgba(26,127,207,.32);
    transform : translateY(-1px);
  }

  /* ── Animations ── */
  @keyframes fadeIn {
    from { opacity:0; transform:translateY(8px); }
    to   { opacity:1; transform:translateY(0); }
  }

  @media (max-width: 540px) {
    .order-card   { flex-wrap: wrap; }
    .qty-controls { width: 100%; justify-content: flex-end; }
  }
</style>

<div class="orders-wrapper">

  <h1 class="page-title">Mes <span>commandes</span></h1>

  {{-- ── Alert ── --}}
  @if(session('success'))
    <div class="alert-success" id="msg">
      <div class="alert-dot">✓</div>
      {{ session('success') }}
    </div>
    <script>setTimeout(() => { document.getElementById('msg').style.display='none'; }, 3000);</script>
  @endif

  {{-- ════════════════════════
       PANIER
  ════════════════════════ --}}
  <p class="section-label">🛒 Panier</p>

  @forelse($pending as $order)
    <div class="order-card">
      <div class="order-icon">💊</div>
      <div class="order-body">
        <div class="order-name">{{ $order->medication->name }}</div>
        <div class="order-meta">
          <span class="meta-pill">{{ $order->medication->price }} DH / unité</span>
          <span class="meta-pill">Qté : {{ $order->quantity }}</span>
          <span class="meta-pill total">{{ $order->total_price }} DH</span>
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

  <a href="{{ route('checkout.page') }}" class="btn-pay">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
      <rect x="1" y="4" width="22" height="16" rx="2"/>
      <line x1="1" y1="10" x2="23" y2="10"/>
    </svg>
    💳 Payer maintenant
  </a>

  <hr class="divider">

  {{-- ════════════════════════
       HISTORIQUE
  ════════════════════════ --}}
  <p class="section-label">📦 Historique</p>

  @forelse($paid as $order)

    {{-- Bouton réclamation --}}
    <button class="btn-reclamation" onclick="toggleForm({{ $order->id }})">
      📩 Réclamation
    </button>

    {{-- Formulaire réclamation stylisé --}}
    <div id="form-{{ $order->id }}" class="complaint-panel">

      <div class="complaint-header">
        <div class="complaint-header-icon">📩</div>
        <div>
          <div class="complaint-header-text">Signaler un problème</div>
          <div class="complaint-header-sub">{{ $order->medication->name }}</div>
        </div>
      </div>

      <form action="{{ route('complaint.store') }}" method="POST">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order->id }}">

        <label class="complaint-label">Type de réclamation</label>
        <select name="type" class="complaint-select">
          <option value="livraison">🚚 Problème de livraison</option>
          <option value="produit">💊 Problème produit</option>
        </select>

        <label class="complaint-label">Décrivez votre problème</label>
        <textarea name="message" class="complaint-textarea" placeholder="Expliquez votre problème en détail..." required></textarea>

        <button type="submit" class="complaint-submit">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
          </svg>
          Envoyer la réclamation
        </button>
      </form>

    </div>

    @php
      $statusClass = match(strtolower($order->status ?? '')) {
        'en attente', 'pending'   => 'status-pending',
        'confirmé',   'confirmed' => 'status-confirmed',
        'livré',      'delivered' => 'status-delivered',
        'annulé',     'cancelled' => 'status-cancelled',
        default                   => 'status-default',
      };

      $statusLabel = match(true) {
        $order->status === 'cancelled'                                      => '❌ Annulée',
        isset($order->delivery) && $order->delivery->status === 'delivered' => '✅ Livrée',
        isset($order->delivery) && $order->delivery->status === 'en_route'  => '🚚 En cours de livraison',
        isset($order->delivery) && $order->delivery->status === 'accepted'  => '📦 Prise par livreur',
        $order->status === 'ready'                                          => '📦 Confirmée par pharmacie',
        $order->status === 'paid'                                           => '🕐 En attente de confirmation',
        default                                                             => $order->status,
      };
    @endphp

    <div class="order-card history">
      <div class="order-icon">📦</div>
      <div class="order-body">
        <div class="order-name">{{ $order->medication->name }}</div>
        <div class="order-meta">
          <span class="meta-pill">Qté : {{ $order->quantity }}</span>
          <span class="meta-pill total">{{ $order->total_price }} DH</span>
        </div>
      </div>
      <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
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
    method : 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ action: action })
  })
  .then(response => {
    if (response.ok) location.reload();
    else alert('Erreur lors de la mise à jour');
  })
  .catch(error => console.error(error));
}
</script>

<script>
function toggleForm(id) {
    let form = document.getElementById('form-' + id);
    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}
</script>