@extends('layouts.app')
@section('title', 'Espace Livreur')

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
  }

  /* ── Glass panel ── */
  .glass-panel {
    background     : rgba(255,255,255,0.72);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border         : 1.5px solid var(--border);
    border-radius  : 24px;
    box-shadow     : var(--shadow-card);
    position       : relative;
    overflow       : hidden;
  }
  .glass-panel::before {
    content      : '';
    position     : absolute;
    right        : -40px; top: -40px;
    width        : 180px; height: 180px;
    background   : #b8ddf5;
    border-radius: 50%;
    filter       : blur(70px);
    opacity      : .55;
    pointer-events: none;
  }

  /* ── Panel header ── */
  .panel-header { margin-bottom: 36px; position: relative; z-index: 1; }
  .panel-header h2 {
    font-size    : clamp(1.5rem, 3vw, 2rem);
    font-weight  : 700;
    color        : var(--text-dark);
    letter-spacing: -.02em;
    margin-bottom: 6px;
  }
  .panel-header p {
    color    : var(--text-muted);
    font-size: .96rem;
  }

  /* ── Cards grid ── */
  .dash-grid {
    display              : grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap                  : 24px;
    position             : relative;
    z-index              : 1;
  }

  /* ── Dash card ── */
  .dash-card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 26px 24px 22px;
    box-shadow   : var(--shadow-card);
    display      : flex;
    flex-direction: column;
    gap          : 6px;
    position     : relative;
    overflow     : hidden;
    transition   : transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    animation    : fadeIn .4s ease both;
  }
  .dash-card:nth-child(1) { animation-delay: .05s; }
  .dash-card:nth-child(2) { animation-delay: .13s; }

  .dash-card::before {
    content   : '';
    position  : absolute;
    top: 0; left: 0; right: 0;
    height    : 4px;
    opacity   : 0;
    transition: opacity var(--transition);
  }
  .dash-card:nth-child(1)::before { background: linear-gradient(90deg, #1a7fcf, #38bdf8); }
  .dash-card:nth-child(2)::before { background: linear-gradient(90deg, #10b981, #34d399); }

  .dash-card:hover {
    transform   : translateY(-5px);
    box-shadow  : var(--shadow-hover);
    border-color: var(--primary);
  }
  .dash-card:hover::before { opacity: 1; }

  /* ── Card top row ── */
  .card-top {
    display    : flex;
    align-items: center;
    gap        : 16px;
    margin-bottom: 10px;
  }

  .card-icon {
    width         : 52px; height: 52px;
    border-radius : 50%;
    display       : flex;
    align-items   : center;
    justify-content: center;
    font-size     : 1.5rem;
    flex-shrink   : 0;
  }
  .icon-blue  { background: var(--primary-light); }
  .icon-green { background: #d1fae5; }

  .card-top h3 {
    font-size  : 1.07rem;
    font-weight: 700;
    color      : var(--text-dark);
    line-height: 1.3;
  }
  .card-top p {
    font-size: .84rem;
    color    : var(--text-muted);
    margin-top: 2px;
  }

  /* ── Buttons ── */
  .btn-primary {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 8px;
    width          : 100%;
    padding        : 13px 18px;
    margin-top     : 14px;
    background     : var(--primary);
    color          : #fff;
    border         : none;
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : .94rem;
    font-weight    : 700;
    cursor         : pointer;
    text-decoration: none;
    text-align     : center;
    transition     : background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow     : 0 2px 10px rgba(26,127,207,.22);
  }
  .btn-primary:hover {
    background: var(--primary-dark);
    box-shadow: 0 4px 18px rgba(26,127,207,.35);
    transform : translateY(-1px);
  }

  .btn-green {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 8px;
    width          : 100%;
    padding        : 13px 18px;
    margin-top     : 14px;
    background     : #10b981;
    color          : #fff;
    border         : none;
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : .94rem;
    font-weight    : 700;
    cursor         : pointer;
    text-decoration: none;
    text-align     : center;
    transition     : background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow     : 0 2px 10px rgba(16,185,129,.22);
  }
  .btn-green:hover {
    background: #059669;
    box-shadow: 0 4px 18px rgba(16,185,129,.35);
    transform : translateY(-1px);
  }

  /* ── Animate ── */
  .animate-fade-in { animation: fadeIn .5s ease both; }
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 500px) {
    .dash-grid { grid-template-columns: 1fr; }
  }
</style>

<div class="w-full max-w-6xl mx-auto px-4 mt-8 animate-fade-in">
  <div class="glass-panel p-8">

    <div class="panel-header">
      <h2>Interface Livreur</h2>
      <p>Salut, prêt pour la prochaine course ?</p>
    </div>

    <div class="dash-grid">

      {{-- ── Card 1 : Courses disponibles ── --}}
      <div class="dash-card">
        <div class="card-top">
          <div class="card-icon icon-blue">🛵</div>
          <div>
            <h3>Courses Disponibles</h3>
            <p>Commandes prêtes en pharmacie</p>
          </div>
        </div>
        <a href="{{ route('delivery.orders') }}" class="btn-primary">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          Rechercher des livraisons
        </a>
      </div>

      {{-- ── Card 2 : Statut livraisons ── --}}
      <div class="dash-card">
        <div class="card-top">
          <div class="card-icon icon-green">📍</div>
          <div>
            <h3>Course(s) en cours</h3>
            <p>Statut de vos livraisons</p>
          </div>
        </div>
        <a href="{{ route('delivery.status') }}" class="btn-green">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
          Mettre à jour le statut
        </a>
      </div>

    </div>
  </div>
</div>

@endsection