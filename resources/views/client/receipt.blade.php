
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
    padding    : 56px 20px 80px;
    display    : flex;
    align-items: flex-start;
    justify-content: center;
  }

  /* ── Receipt card ── */
  .receipt-card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    box-shadow   : var(--shadow-card);
    width        : 100%;
    max-width    : 460px;
    overflow     : hidden;
    animation    : fadeIn .4s ease both;
  }

  /* ── Header strip ── */
  .receipt-header {
    background   : var(--primary);
    padding      : 28px 32px 22px;
    text-align   : center;
    position     : relative;
  }
  .receipt-header .brand {
    font-size  : .8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .14em;
    color      : rgba(255,255,255,.7);
    margin-bottom: 6px;
  }
  .receipt-header h1 {
    font-size  : 1.4rem;
    font-weight: 700;
    color      : #fff;
    letter-spacing: -.01em;
  }

  /* ── Success badge ── */
  .success-badge {
    display      : inline-flex;
    align-items  : center;
    gap          : 7px;
    background   : #22c55e;
    color        : #fff;
    border-radius: 20px;
    padding      : 5px 16px;
    font-size    : .85rem;
    font-weight  : 700;
    margin-top   : 14px;
    box-shadow   : 0 2px 10px rgba(34,197,94,.35);
  }
  .success-badge::before {
    content: '✔'; font-size: .85rem;
  }

  /* ── Body ── */
  .receipt-body { padding: 28px 32px 32px; }

  /* ── Row ── */
  .receipt-row {
    display        : flex;
    justify-content: space-between;
    align-items    : center;
    padding        : 14px 0;
    border-bottom  : 1px solid var(--border);
    gap            : 12px;
  }
  .receipt-row:last-of-type { border-bottom: none; }

  .row-label {
    display    : flex;
    align-items: center;
    gap        : 8px;
    font-size  : .87rem;
    font-weight: 600;
    color      : var(--text-muted);
    text-transform: uppercase;
    letter-spacing: .06em;
    flex-shrink: 0;
  }
  .row-label .icon {
    width: 30px; height: 30px;
    border-radius: 8px;
    background: var(--primary-light);
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem;
  }

  .row-value {
    font-size  : .97rem;
    font-weight: 600;
    color      : var(--text-dark);
    text-align : right;
  }

  /* ── Total row ── */
  .total-row {
    display        : flex;
    justify-content: space-between;
    align-items    : center;
    background     : var(--primary-light);
    border         : 1.5px solid var(--border);
    border-radius  : 13px;
    padding        : 16px 20px;
    margin-top     : 20px;
  }
  .total-label {
    font-size  : .9rem;
    font-weight: 700;
    color      : var(--text-body);
    text-transform: uppercase;
    letter-spacing: .07em;
  }
  .total-amount {
    font-size  : 1.5rem;
    font-weight: 700;
    color      : var(--primary);
  }

  /* ── Divider ── */
  .dashed-divider {
    border    : none;
    border-top: 2px dashed var(--border);
    margin    : 24px 0 20px;
  }

  /* ── Footer note ── */
  .receipt-footer {
    text-align: center;
    font-size : .78rem;
    color     : var(--text-muted);
    padding-top: 4px;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 500px) {
    .receipt-body { padding: 22px 18px 26px; }
    .receipt-header { padding: 22px 18px 18px; }
  }
</style>

<div class="receipt-card" style="border:1px solid #000; padding:20px; width:400px;">

  <div class="receipt-header">
    <div class="brand">E-Pharma · Santé & Livraison</div>
    <h1>🧾 Reçu de paiement</h1>
    <div class="success-badge">Paiement confirmé</div>
  </div>

  <div class="receipt-body">

    {{-- USER INFO --}}
    <div class="receipt-row">
      <div class="row-label"><span class="icon">👤</span> Nom</div>
      <div class="row-value">{{ $orders->first()->user->name ?? 'N/A' }}</div>
    </div>

    <div class="receipt-row">
      <div class="row-label"><span class="icon">📞</span> Téléphone</div>
      <div class="row-value">{{ $orders->first()->user->phone ?? 'N/A' }}</div>
    </div>

    <div class="receipt-row">
      <div class="row-label"><span class="icon">📍</span> Adresse</div>
      <div class="row-value">{{ $orders->first()->user->address ?? 'N/A' }}</div>
    </div>

    <hr class="dashed-divider">

    {{-- MEDICATIONS --}}
    @php $total = 0; @endphp

    @foreach($orders as $order)
      <div class="receipt-row">
        <div class="row-label"><span class="icon">💊</span> Médicament</div>
        <div class="row-value">
          {{ $order->medication->name }} (x{{ $order->quantity }})
        </div>
      </div>

      @php $total += $order->total_price; @endphp
    @endforeach

   <div class="receipt-row">
  <div class="row-label"><span class="icon">🗓️</span> Date</div>
  <div class="row-value">
    @if($orders->isNotEmpty())
      {{ $orders->first()->created_at->format('d/m/Y') }}
    @else
      N/A
    @endif
  </div>
</div>

    {{-- TOTAL --}}
    <div class="total-row">
      <span class="total-label">Total payé</span>
      <span class="total-amount">{{ $total }} DH</span>
    </div>

    <p class="receipt-footer">
      © 2026 E-Pharma. L'excellence au service de votre santé.
    </p>

  </div>
</div>