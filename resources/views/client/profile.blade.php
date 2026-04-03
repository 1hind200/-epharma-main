@extends('layouts.app')
@section('content')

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
  .profile-wrapper {
    max-width     : 680px;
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
    margin-bottom: 16px;
  }

  /* ── Divider ── */
  .divider { border: none; border-top: 1.5px solid var(--border); }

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
    content: '✓'; display: inline-flex; align-items: center; justify-content: center;
    width: 22px; height: 22px; background: #1a7a3f; color: #fff;
    border-radius: 50%; font-size: .75rem; flex-shrink: 0;
  }

  /* ── Card ── */
  .card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 28px 30px;
    box-shadow   : var(--shadow-card);
    animation    : fadeIn .35s ease both;
  }

  /* ── User info row (name / email) ── */
  .user-info-row {
    display      : flex;
    align-items  : center;
    gap          : 16px;
    padding      : 14px 0;
    border-bottom: 1px solid var(--border);
  }
  .user-info-row:last-of-type { border-bottom: none; margin-bottom: 18px; }

  .info-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: var(--primary-light);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
  }
  .info-label { font-size: .8rem; color: var(--text-muted); font-weight: 500; }
  .info-value { font-size: .97rem; color: var(--text-dark); font-weight: 600; }

  /* ── Form fields ── */
  .field-group {
    display: flex; flex-direction: column; gap: 5px;
    margin-bottom: 18px;
  }
  .field-label {
    font-size: .83rem; font-weight: 600; color: var(--text-body);
  }
  .field-input {
    width: 100%; padding: 13px 16px;
    border: 1.5px solid var(--border); border-radius: var(--radius-btn);
    background: var(--bg-card); font-family: var(--font);
    font-size: .96rem; color: var(--text-dark); outline: none;
    transition: border-color var(--transition), box-shadow var(--transition);
  }
  .field-input::placeholder { color: var(--text-muted); }
  .field-input:focus {
    border-color: var(--primary);
    box-shadow  : 0 0 0 3px rgba(26,127,207,.15);
  }

  /* ── Primary button ── */
  button {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 13px 20px; margin-top: 8px;
    background: var(--primary); color: #fff;
    border: none; border-radius: var(--radius-btn);
    font-family: var(--font); font-size: .97rem; font-weight: 700;
    cursor: pointer;
    transition: background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow: 0 2px 12px rgba(26,127,207,.25);
  }
  button:hover {
    background: var(--primary-dark);
    box-shadow: 0 4px 18px rgba(26,127,207,.35);
    transform: translateY(-1px); opacity: 1;
  }
  button:active { transform: translateY(0); }

  /* ── Stats grid ── */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
  }
  .stat-item {
    background   : var(--primary-light);
    border       : 1.5px solid var(--border);
    border-radius: 14px;
    padding      : 18px 14px;
    text-align   : center;
    transition   : transform var(--transition), box-shadow var(--transition);
  }
  .stat-item:hover { transform: translateY(-3px); box-shadow: var(--shadow-hover); }
  .stat-icon  { font-size: 1.5rem; margin-bottom: 8px; }
  .stat-value { font-size: 1.2rem; font-weight: 700; color: var(--primary); }
  .stat-label { font-size: .78rem; color: var(--text-muted); font-weight: 500; margin-top: 2px; }

  /* ── Toggle history button ── */
  .btn-toggle {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 12px 20px;
    background: transparent; color: var(--primary);
    border: 1.5px solid var(--border); border-radius: var(--radius-btn);
    font-family: var(--font); font-size: .95rem; font-weight: 600;
    cursor: pointer; transition: background var(--transition), border-color var(--transition);
    box-shadow: none; margin-top: 0;
  }
  .btn-toggle:hover { background: var(--primary-light); border-color: var(--primary); transform: none; box-shadow: none; }

  /* ── History items ── */
  #history { display: none; flex-direction: column; gap: 12px; margin-top: 16px; }
  #history.open { display: flex; }

  .history-card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: 14px;
    padding      : 18px 22px;
    display      : flex;
    align-items  : center;
    gap          : 16px;
    box-shadow   : 0 2px 12px rgba(26,127,207,.07);
    animation    : fadeIn .3s ease both;
    transition   : transform var(--transition);
  }
  .history-card:hover { transform: translateY(-3px); }

  .history-icon {
    width: 40px; height: 40px; border-radius: 11px;
    background: var(--primary-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
  }
  .history-name { font-size: .97rem; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
  .history-meta { display: flex; flex-wrap: wrap; gap: 8px; }
  .meta-pill {
    display: inline-flex; align-items: center; gap: 4px;
    background: var(--primary-light); color: var(--text-body);
    border-radius: 20px; padding: 3px 10px;
    font-size: .79rem; font-weight: 500; border: 1px solid var(--border);
  }
  .history-date {
    margin-left: auto; font-size: .8rem;
    color: var(--text-muted); white-space: nowrap; flex-shrink: 0;
  }

  .empty-state {
    display: flex; flex-direction: column; align-items: center; gap: 8px;
    padding: 32px; color: var(--text-muted); font-size: .93rem; font-weight: 500;
  }
  .empty-state .empty-icon { font-size: 1.8rem; opacity: .5; }

  /* ── Animation ── */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 500px) {
    .stats-grid { grid-template-columns: 1fr; }
    .card { padding: 22px 16px; }
    body { padding: 32px 14px 60px; }
  }
</style>

<div class="profile-wrapper">

  {{-- ── Title ── --}}
  <h2 class="page-title">Mes <span>Informations</span></h2>

  {{-- ── Alert ── --}}
  @if(session('success'))
    <div class="alert-success" id="msg" style="background:#d4edda; padding:10px;">
      {{ session('success') }}
    </div>
    <script>setTimeout(() => { document.getElementById('msg').style.display='none'; }, 3000);</script>
  @endif

  {{-- ════════════════════════════
       EDIT FORM
  ════════════════════════════ --}}
  <div class="card">
    <p class="section-label">✏️ Modifier mes infos</p>

    {{-- Read-only info rows --}}
    <div class="user-info-row">
      <div class="info-icon">👤</div>
      <div><div class="info-label">Nom</div><div class="info-value">{{ $user->name }}</div></div>
    </div>
    <div class="user-info-row">
      <div class="info-icon">✉️</div>
      <div><div class="info-label">Email</div><div class="info-value">{{ $user->email }}</div></div>
    </div>

    <form action="{{ route('client.profile.update') }}" method="POST">
      @csrf

      <div class="field-group">
        <label class="field-label">Téléphone</label>
        <input class="field-input" type="text" name="phone" value="{{ $user->phone }}" placeholder="06 00 00 00 00">
      </div>

      <div class="field-group">
        <label class="field-label">Adresse de livraison</label>
        <input class="field-input" type="text" name="address" value="{{ $user->address }}" placeholder="Rue, Ville, Code postal">
      </div>

      <button type="submit">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        Enregistrer
      </button>
    </form>
  </div>

  <hr class="divider">

  {{-- ════════════════════════════
       STATS
  ════════════════════════════ --}}
  <div class="card" style="border:1px solid #ccc; padding:10px; margin-bottom:20px;">
    <p class="section-label">📊 Mes statistiques</p>
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-icon">📦</div>
        <div class="stat-value">{{ $totalOrders }}</div>
        <div class="stat-label">Commandes</div>
      </div>
      <div class="stat-item">
        <div class="stat-icon">💰</div>
        <div class="stat-value">{{ $totalSpent }} DH</div>
        <div class="stat-label">Total dépensé</div>
      </div>
      <div class="stat-item">
        <div class="stat-icon">🕒</div>
        <div class="stat-value" style="font-size:.95rem;">
          {{ $lastOrder ? $lastOrder->created_at->format('d/m/Y') : '—' }}
        </div>
        <div class="stat-label">Dernière commande</div>
      </div>
    </div>
  </div>

  <hr class="divider">

  {{-- ════════════════════════════
       HISTORIQUE
  ════════════════════════════ --}}
  <div class="card">
    <p class="section-label">📦 Historique</p>

    <button class="btn-toggle" onclick="toggleHistory()" id="toggle-btn">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
      Voir l'historique
    </button>

    <div id="history">
      @forelse($orders as $order)
        <div class="history-card" style="border:1px solid #ccc; margin:10px; padding:10px;">
          <div class="history-icon">💊</div>
          <div style="flex-grow:1; min-width:0;">
            <div class="history-name">{{ $order->medication->name }}</div>
            <div class="history-meta">
              <span class="meta-pill">Qté : {{ $order->quantity }}</span>
              <span class="meta-pill">{{ $order->total_price }} DH</span>
            </div>
          </div>
          <div class="history-date">{{ $order->created_at->format('d/m/Y') }}</div>
        </div>
      @empty
        <div class="empty-state">
          <div class="empty-icon">📦</div>
          <p>Aucune commande</p>
        </div>
      @endforelse
    </div>
  </div>

</div>

<script>
function toggleHistory() {
  const div = document.getElementById('history');
  const btn = document.getElementById('toggle-btn');
  const isOpen = div.classList.toggle('open');
  btn.innerHTML = isOpen
    ? `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg> Masquer l'historique`
    : `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg> Voir l'historique`;
}
</script>

@endsection