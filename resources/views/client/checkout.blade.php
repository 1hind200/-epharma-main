<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

  :root {
    --bg-page      : #ddeef8;
    --bg-card      : #ffffff;
    --primary      : #1a7fcf;
    --primary-dark : #155fa0;
    --primary-light: #e8f4fd;
    --accent       : #38bdf8;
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

  /* ── Page wrapper ── */
  .pay-wrapper {
    max-width: 680px;
    margin   : 0 auto;
    display  : flex;
    flex-direction: column;
    gap      : 24px;
  }

  /* ── Page title ── */
  .pay-title {
    font-size    : 1.9rem;
    font-weight  : 700;
    color        : var(--text-dark);
    text-align   : center;
    letter-spacing: -.02em;
  }
  .pay-title span { color: var(--primary); }

  /* ── Alerts ── */
  .alert {
    display      : flex;
    align-items  : center;
    gap          : 10px;
    border-radius: var(--radius-btn);
    padding      : 13px 18px;
    font-size    : .92rem;
    font-weight  : 500;
    animation    : fadeIn .3s ease;
  }
  .alert-success {
    background: #e6f7ee;
    color     : #1a7a3f;
    border    : 1px solid #a3d9b8;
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
  .alert-error {
    background: #fff0f0;
    color     : #c0392b;
    border    : 1px solid #f5b7b1;
  }
  .alert-error::before {
    content       : '!';
    display       : inline-flex;
    align-items   : center;
    justify-content: center;
    width         : 22px; height: 22px;
    background    : #c0392b;
    color         : #fff;
    border-radius : 50%;
    font-size     : .78rem;
    font-weight   : 700;
    flex-shrink   : 0;
  }

  /* ── Section card (orders + form) ── */
  .card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 28px 30px;
    box-shadow   : var(--shadow-card);
  }

  /* ── Section heading inside card ── */
  .section-label {
    font-size    : .78rem;
    font-weight  : 700;
    text-transform: uppercase;
    letter-spacing: .12em;
    color        : var(--primary);
    margin-bottom: 18px;
  }

  /* ── Order rows ── */
  .order-row {
    display        : flex;
    align-items    : center;
    justify-content: space-between;
    gap            : 12px;
    padding        : 14px 0;
    border-bottom  : 1px solid var(--border);
  }
  .order-row:last-child { border-bottom: none; }

  .order-name {
    font-weight: 600;
    font-size  : .97rem;
    color      : var(--text-dark);
  }
  .order-qty {
    font-size : .85rem;
    color     : var(--text-muted);
    margin-top: 2px;
  }
  .order-price {
    font-size  : 1rem;
    font-weight: 700;
    color      : var(--primary);
    white-space: nowrap;
  }

  .empty-msg {
    text-align: center;
    color     : var(--text-muted);
    padding   : 18px 0;
    font-size : .95rem;
  }

  /* ── Total row ── */
  .total-row {
    display        : flex;
    justify-content: space-between;
    align-items    : center;
    padding        : 18px 30px;
    background     : var(--primary-light);
    border         : 1.5px solid var(--border);
    border-radius  : var(--radius-card);
  }
  .total-label {
    font-size  : 1rem;
    font-weight: 600;
    color      : var(--text-body);
  }
  .total-amount {
    font-size  : 1.4rem;
    font-weight: 700;
    color      : var(--primary);
  }

  /* ── Payment form inputs ── */
  .field-group {
    display       : flex;
    flex-direction: column;
    gap           : 4px;
    margin-bottom : 18px;
  }
  .field-group:last-of-type { margin-bottom: 0; }

  .field-label {
    font-size  : .83rem;
    font-weight: 600;
    color      : var(--text-body);
  }

  .field-input {
    width        : 100%;
    padding      : 13px 16px;
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-btn);
    background   : var(--bg-card);
    font-family  : var(--font);
    font-size    : .96rem;
    color        : var(--text-dark);
    outline      : none;
    transition   : border-color var(--transition), box-shadow var(--transition);
  }
  .field-input::placeholder { color: var(--text-muted); }
  .field-input:focus {
    border-color: var(--primary);
    box-shadow  : 0 0 0 3px rgba(26,127,207,.15);
  }

  /* Two-column row for expiry + cvv */
  .field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap    : 16px;
  }

  /* ── Buttons ── */
  .btn-primary {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 8px;
    width          : 100%;
    padding        : 14px 20px;
    margin-top     : 24px;
    background     : var(--primary);
    color          : #fff;
    border         : none;
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : 1rem;
    font-weight    : 700;
    cursor         : pointer;
    transition     : background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow     : 0 2px 12px rgba(26,127,207,.28);
    letter-spacing : .01em;
  }
  .btn-primary:hover {
    background : var(--primary-dark);
    box-shadow : 0 4px 20px rgba(26,127,207,.38);
    transform  : translateY(-1px);
  }
  .btn-primary:active { transform: translateY(0); }

  .btn-back {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 7px;
    width          : 100%;
    padding        : 13px 20px;
    background     : transparent;
    color          : var(--primary);
    border         : 1.5px solid var(--border);
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : .95rem;
    font-weight    : 600;
    cursor         : pointer;
    transition     : background var(--transition), border-color var(--transition);
    text-decoration: none;
  }
  .btn-back:hover {
    background  : var(--primary-light);
    border-color: var(--primary);
  }

  /* ── Divider ── */
  .divider {
    border    : none;
    border-top: 1.5px solid var(--border);
  }

  /* ── Keyframes ── */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .card { animation: fadeIn .35s ease both; }

  @media (max-width: 500px) {
    .field-row { grid-template-columns: 1fr; }
    .card { padding: 22px 18px; }
    .total-row { padding: 16px 18px; }
  }
</style>

{{-- ════════════════════════════════════════════
     PAIEMENT PAGE
════════════════════════════════════════════ --}}
<div class="pay-wrapper">

  {{-- Title --}}
  <h1 class="pay-title">Paiement <span>sécurisé</span></h1>

  {{-- Alerts --}}
  @if(session('success'))
    <div class="alert alert-success" id="msg" style="background:#d4edda; padding:10px; margin-bottom:10px;">
      {{ session('success') }}
    </div>
    <script>setTimeout(() => { document.getElementById('msg').style.display = 'none'; }, 3000);</script>
  @endif

  @if(session('error'))
    <div class="alert alert-error" style="background:#f8d7da; padding:10px; margin-bottom:10px;">
      {{ session('error') }}
    </div>
  @endif

  {{-- ── Order summary card ── --}}
  <div class="card">
    <p class="section-label">🛒 Votre commande</p>

    @php $total = 0; @endphp

    @forelse($orders as $order)
      <div class="order-row" style="border:1px solid #ccc; margin:10px; padding:10px;">
        <div>
          <div class="order-name">{{ $order->medication->name }}</div>
          <div class="order-qty">Quantité : {{ $order->quantity }}</div>
        </div>
        <div class="order-price">{{ $order->total_price }} DH</div>
      </div>
      @php $total += $order->total_price; 
      
      @endphp
    @empty
      <p class="empty-msg">Aucune commande en cours.</p>
    @endforelse
  </div>

  {{-- ── Total ── --}}
  <div class="total-row">
    <span class="total-label">Total à payer</span>
    <span class="total-amount">{{ $total }} DH</span>
  </div>

  <hr class="divider">

  {{-- ── Payment form card ── --}}
 <div class="card">
  <p class="section-label">💳 Informations de paiement</p>

  <form action="{{ route('orders.checkout') }}" method="POST">
    @csrf

    <div class="field-group">
      <label class="field-label">Numéro de carte</label>
      <input class="field-input" type="text" name="card" placeholder="1234 5678 9012 3456" required>
    </div>

    <div class="field-row">
      <div class="field-group">
        <label class="field-label">Date d'expiration</label>
        <input class="field-input" type="text" name="date" placeholder="MM/YY" required>
      </div>
      <div class="field-group">
        <label class="field-label">CVV</label>
        <input class="field-input" type="text" name="cvv" placeholder="123" required>
      </div>
    </div>

    <!-- ✅ BUTTON داخل نفس الفورم -->
    <button type="submit" class="btn-primary">
      Confirmer le paiement
    </button>

  </form>

  <!-- زر الرجوع خارج الفورم -->
  <a href="{{ route('orders.index') }}" class="btn-back">
    Retour au panier
  </a>
</div>