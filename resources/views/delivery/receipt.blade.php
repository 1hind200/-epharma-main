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

  .slip-wrapper {
    max-width     : 560px;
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

  /* ── Alert success ── */
  .alert-success {
    display: flex; align-items: center; gap: 10px;
    background: #e6f7ee; color: #1a7a3f;
    border: 1px solid #a3d9b8; border-radius: var(--radius-btn);
    padding: 12px 18px; font-size: .93rem; font-weight: 500;
    animation: fadeIn .3s ease;
  }
  .alert-success::before {
    content: '✓'; display: inline-flex; align-items: center; justify-content: center;
    width: 22px; height: 22px; background: #1a7a3f; color: #fff;
    border-radius: 50%; font-size: .75rem; flex-shrink: 0;
  }

  /* ── Card ── */
  .card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 26px 28px;
    box-shadow   : var(--shadow-card);
    animation    : fadeIn .38s ease both;
  }

  /* ── Section label ── */
  .section-label {
    font-size: .77rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .12em;
    color: var(--primary); margin-bottom: 16px;
  }

  /* ── Info rows ── */
  .info-row {
    display: flex; align-items: center; gap: 14px;
    padding: 13px 0; border-bottom: 1px solid var(--border);
  }
  .info-row:last-of-type { border-bottom: none; }

  .info-icon {
    width: 36px; height: 36px; border-radius: 10px;
    background: var(--primary-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
  }
  .info-label { font-size: .79rem; color: var(--text-muted); font-weight: 500; }
  .info-value { font-size: .96rem; color: var(--text-dark); font-weight: 600; }

  /* ── Medication row ── */
  .med-row {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding: 14px 0;
  }
  .med-name { font-size: 1rem; font-weight: 700; color: var(--text-dark); }
  .med-qty {
    background: var(--primary-light); color: var(--primary);
    border: 1px solid var(--border); border-radius: 20px;
    padding: 4px 12px; font-size: .83rem; font-weight: 700;
  }

  /* ── Total row ── */
  .total-row {
    display: flex; justify-content: space-between; align-items: center;
    background: var(--primary-light); border: 1.5px solid var(--border);
    border-radius: 13px; padding: 15px 20px; margin-top: 4px;
  }
  .total-label { font-size: .88rem; font-weight: 700; color: var(--text-body); text-transform: uppercase; letter-spacing: .07em; }
  .total-amount { font-size: 1.4rem; font-weight: 700; color: var(--primary); }

  /* ── Distance pills ── */
  .meta-row {
    display: flex; gap: 10px; flex-wrap: wrap; margin-top: 4px;
  }
  .meta-pill {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--primary-light); color: var(--text-body);
    border: 1px solid var(--border); border-radius: 20px;
    padding: 5px 13px; font-size: .83rem; font-weight: 500;
  }

  /* ── Status banner ── */
  .status-banner {
    display: flex; align-items: center; gap: 12px;
    border-radius: 13px; padding: 16px 20px;
    font-size: .95rem; font-weight: 700;
    border-width: 1.5px; border-style: solid;
  }
  .status-banner .dot {
    width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0;
  }
  .status-waiting  { background:#fff8e1; color:#b45309; border-color:#fde68a; }
  .status-waiting .dot  { background:#f59e0b; }
  .status-accepted { background:var(--primary-light); color:var(--primary); border-color:var(--border); }
  .status-accepted .dot { background:var(--primary); }
  .status-en_route { background:#e8f4fd; color:var(--primary); border-color:var(--border); }
  .status-en_route .dot { background:var(--primary); animation: pulse 1.2s infinite; }
  .status-delivered { background:#d1fae5; color:#15803d; border-color:#a3d9b8; }
  .status-delivered .dot { background:#22c55e; }

  @keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:.4; transform:scale(1.4); }
  }

  /* ── Action buttons ── */
  .btn-start {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 14px 20px;
    background: #f59e0b; color: #fff;
    border: none; border-radius: var(--radius-btn);
    font-family: var(--font); font-size: 1rem; font-weight: 700;
    cursor: pointer;
    transition: background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow: 0 2px 10px rgba(245,158,11,.28);
  }
  .btn-start:hover { background:#d97706; box-shadow:0 4px 16px rgba(245,158,11,.38); transform:translateY(-1px); }

  .btn-done {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 14px 20px;
    background: #22c55e; color: #fff;
    border: none; border-radius: var(--radius-btn);
    font-family: var(--font); font-size: 1rem; font-weight: 700;
    cursor: pointer;
    transition: background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow: 0 2px 10px rgba(34,197,94,.28);
  }
  .btn-done:hover { background:#16a34a; box-shadow:0 4px 16px rgba(34,197,94,.38); transform:translateY(-1px); }

  .delivered-badge {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    background: #d1fae5; color: #15803d;
    border: 1.5px solid #a3d9b8; border-radius: var(--radius-btn);
    padding: 14px 20px; font-size: 1rem; font-weight: 700;
  }

  /* ── Divider ── */
  .divider { border: none; border-top: 1.5px solid var(--border); }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 480px) {
    .card { padding: 20px 16px; }
  }
</style>

<div class="slip-wrapper">

  <h1 class="page-title">Bon de <span>livraison</span></h1>

  {{-- ── Alert ── --}}
  @if(session('success'))
    <div class="alert-success" id="msg" style="background:#d4edda;padding:10px;margin-bottom:10px;">
      {{ session('success') }}
    </div>
    <script>setTimeout(() => { document.getElementById('msg').style.display='none'; }, 3000);</script>
  @endif

  {{-- ════════════════
       CLIENT INFO
  ════════════════ --}}
  <div class="card" style="border:1px solid #000; padding:20px;">
    <p class="section-label">👤 Informations client</p>

    <div class="info-row">
      <div class="info-icon">👤</div>
      <div><div class="info-label">Nom</div><div class="info-value">{{ $order->user->name ?? 'N/A' }}</div></div>
    </div>
    <div class="info-row">
      <div class="info-icon">📞</div>
      <div><div class="info-label">Téléphone</div><div class="info-value">{{ $order->user->phone ?? 'N/A' }}</div></div>
    </div>
    <div class="info-row">
      <div class="info-icon">📍</div>
      <div><div class="info-label">Adresse</div><div class="info-value">{{ $order->user->address ?? 'N/A' }}</div></div>
    </div>
  </div>

  {{-- ════════════════
       MEDICATION
  ════════════════ --}}
  <div class="card">
    <p class="section-label">💊 Médicaments</p>
    <div class="med-row">
      <span class="med-name">{{ $order->medication->name }}</span>
      <span class="med-qty">x{{ $order->quantity }}</span>
    </div>
    <hr class="divider" style="margin: 4px 0 14px;">
    <div class="total-row">
      <span class="total-label">Total</span>
      <span class="total-amount">{{ $order->total_price }} DH</span>
    </div>
    <div class="meta-row" style="margin-top:14px;">
      <span class="meta-pill">📍 Distance : 2.3 km</span>
      <span class="meta-pill">⏱ Temps estimé : 10 min</span>
    </div>
  </div>

  {{-- ════════════════
       STATUS
  ════════════════ --}}
  @php $status = $order->delivery->status ?? 'not_started'; @endphp

  <div class="card">
    <p class="section-label">🚚 Statut de livraison</p>

    @if($status == 'not_started')
      <div class="status-banner status-waiting">
        <div class="dot"></div> En attente de prise en charge
      </div>

    @elseif($status == 'accepted')
      <div class="status-banner status-accepted">
        <div class="dot"></div> Accepté — prêt à partir
      </div>

    @elseif($status == 'en_route')
      <div class="status-banner status-en_route">
        <div class="dot"></div> En cours de livraison
      </div>

    @elseif($status == 'delivered')
      <div class="status-banner status-delivered">
        <div class="dot"></div> Livraison terminée avec succès
      </div>
    @endif
  </div>

  {{-- ════════════════
       ACTIONS
  ════════════════ --}}
  @if($status == 'accepted')
    <form action="{{ route('delivery.start', $order->id) }}" method="POST">
      @csrf
      <button type="submit" class="btn-start" style="background:orange;color:white;padding:10px;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
        Démarrer la livraison
      </button>
    </form>
  @endif

  @if($status == 'en_route')
    <form action="{{ route('delivery.done', $order->id) }}" method="POST">
      @csrf
      <button type="submit" class="btn-done" style="background:green;color:white;padding:10px;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        Marquer comme livré
      </button>
    </form>
  @endif

  @if($status == 'delivered')
    <div class="delivered-badge" style="color:green;font-weight:bold;">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
      Livraison terminée
    </div>
  @endif

</div>