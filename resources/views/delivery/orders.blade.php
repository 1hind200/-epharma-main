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
  .courses-wrapper {
    max-width     : 740px;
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

  /* ── Icon ── */
  .order-icon {
    width: 50px; height: 50px;
    border-radius: 14px;
    background: var(--primary-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; flex-shrink: 0;
  }

  /* ── Body ── */
  .order-body { flex-grow: 1; min-width: 0; }

  .order-id {
    font-size: .75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .1em;
    color: var(--text-muted); margin-bottom: 4px;
  }
  .order-name {
    font-size: 1rem; font-weight: 700;
    color: var(--text-dark); margin-bottom: 8px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .order-meta {
    display: flex; flex-wrap: wrap; gap: 8px;
  }
  .meta-pill {
    display: inline-flex; align-items: center; gap: 4px;
    background: var(--primary-light); color: var(--text-body);
    border-radius: 20px; padding: 3px 11px;
    font-size: .8rem; font-weight: 500; border: 1px solid var(--border);
  }

  /* ── Action buttons ── */
  .order-actions {
    display    : flex;
    flex-direction: column;
    gap        : 8px;
    flex-shrink: 0;
  }

  .btn-accept, .btn-refuse {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 6px;
    padding        : 9px 18px;
    border         : none;
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : .86rem;
    font-weight    : 700;
    cursor         : pointer;
    white-space    : nowrap;
    transition     : transform var(--transition), box-shadow var(--transition), background var(--transition);
  }
  .btn-accept {
    background: #22c55e; color: #fff;
    box-shadow: 0 2px 8px rgba(34,197,94,.25);
  }
  .btn-accept:hover {
    background: #16a34a;
    box-shadow: 0 4px 14px rgba(34,197,94,.38);
    transform : scale(1.04);
  }
  .btn-refuse {
    background: #fff0f0; color: #c0392b;
    border: 1.5px solid #f5b7b1;
  }
  .btn-refuse:hover {
    background: #ffe0e0;
    transform : scale(1.04);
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

  @media (max-width: 540px) {
    .order-card    { flex-wrap: wrap; }
    .order-actions { flex-direction: row; width: 100%; }
    .btn-accept, .btn-refuse { flex: 1; }
  }
</style>

<div class="courses-wrapper">

  <h2 class="page-title">Courses <span>disponibles</span></h2>

  @forelse($orders as $order)
    <div class="order-card" style="border:1px solid #ccc; margin:10px; padding:10px;">

      <div class="order-icon">🛵</div>

      <div class="order-body">
        <div class="order-id">Commande #{{ $order->id }}</div>
        <div class="order-name">{{ $order->medication->name ?? 'Médicament #' . $order->medication_id }}</div>
        <div class="order-meta">
          <span class="meta-pill">Qté : {{ $order->quantity }}</span>
          <span class="meta-pill" style="font-weight:700; color:var(--primary);">{{ $order->total_price }} DH</span>
        </div>
      </div>

      <div class="order-actions">
        <form action="{{ route('delivery.accept', $order->id) }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="btn-accept" style="background:green;color:white;padding:5px 10px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            Accepter
          </button>
        </form>

        <form action="{{ route('delivery.refuse', $order->id) }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="btn-refuse" style="background:red;color:white;padding:5px 10px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            Refuser
          </button>
        </form>
      </div>

    </div>
  @empty
    <div class="empty-state">
      <div class="empty-icon">📦</div>
      <p>Aucune course disponible pour le moment</p>
    </div>
  @endforelse

</div>