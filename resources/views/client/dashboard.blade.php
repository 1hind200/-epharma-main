@extends('layouts.app')
@section('title', 'Espace Client')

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

  body {
    font-family: var(--font);
    background : var(--bg-page);
    color      : var(--text-dark);
    min-height : 100vh;
  }

  /* ── Glass panel ── */
  .glass-panel {
    background   : rgba(255,255,255,0.72);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border       : 1.5px solid var(--border);
    border-radius: 24px;
    box-shadow   : var(--shadow-card);
  }

  /* ── Dashboard title ── */
  .glass-panel h2 {
    font-size    : clamp(1.5rem, 3vw, 2rem);
    font-weight  : 700;
    color        : var(--text-dark);
    letter-spacing: -.02em;
    margin-bottom: 6px;
  }
  .glass-panel > div > p {
    color        : var(--text-muted);
    font-size    : .96rem;
    margin-bottom: 36px;
  }

  /* ── Dashboard cards ── */
  .dash-card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 28px 24px 24px;
    box-shadow   : var(--shadow-card);
    display      : flex;
    flex-direction: column;
    gap          : 8px;
    position     : relative;
    overflow     : hidden;
    transition   : transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    animation    : fadeIn .4s ease both;
  }
  .dash-card::before {
    content   : '';
    position  : absolute;
    top: 0; left: 0; right: 0;
    height    : 4px;
    opacity   : 0;
    transition: opacity var(--transition);
  }
  .dash-card:hover {
    transform   : translateY(-5px);
    box-shadow  : var(--shadow-hover);
    border-color: var(--primary);
  }
  .dash-card:hover::before { opacity: 1; }

  /* accent top-border per card */
  .dash-card:nth-child(1)::before { background: linear-gradient(90deg, #1a7fcf, #38bdf8); }
  .dash-card:nth-child(2)::before { background: linear-gradient(90deg, #10b981, #34d399); }
  .dash-card:nth-child(3)::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }

  /* ── Icon badge ── */
  .dash-card .icon-badge {
    width         : 46px; height: 46px;
    border-radius : 13px;
    display       : flex;
    align-items   : center;
    justify-content: center;
    font-size     : 1.3rem;
    margin-bottom : 6px;
    flex-shrink   : 0;
  }
  .icon-blue   { background: var(--primary-light); }
  .icon-green  { background: #d1fae5; }
  .icon-purple { background: #ede9fe; }

  /* ── Card heading ── */
  .dash-card h3 {
    font-size  : 1.05rem;
    font-weight: 700;
    color      : var(--text-dark);
    line-height: 1.3;
  }

  /* ── Card description ── */
  .dash-card p {
    font-size : .87rem;
    color     : var(--text-muted);
    flex-grow : 1;
    line-height: 1.5;
  }

  /* ── Primary button ── */
  button {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    width          : 100%;
    padding        : 12px 18px;
    margin-top     : 10px;
    background     : var(--primary);
    color          : #fff;
    border         : none;
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : .93rem;
    font-weight    : 600;
    cursor         : pointer;
    transition     : background var(--transition), box-shadow var(--transition), transform var(--transition);
    box-shadow     : 0 2px 10px rgba(26,127,207,.22);
  }
  button:hover {
    background : var(--primary-dark);
    box-shadow : 0 4px 18px rgba(26,127,207,.35);
    transform  : translateY(-1px);
    opacity    : 1;
  }
  button:active { transform: translateY(0); }

  /* ── Outline link buttons ── */
  .btn-outline {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    width          : 100%;
    padding        : 12px 18px;
    margin-top     : 10px;
    background     : var(--primary-light);
    color          : var(--primary);
    border         : 1.5px solid var(--border);
    border-radius  : var(--radius-btn);
    font-family    : var(--font);
    font-size      : .93rem;
    font-weight    : 600;
    cursor         : pointer;
    text-decoration: none;
    text-align     : center;
    transition     : background var(--transition), border-color var(--transition);
  }
  .btn-outline:hover {
    background  : #d0e9f8;
    border-color: var(--primary);
  }

  /* ── Fade-in animation ── */
  .animate-fade-in { animation: fadeIn .5s ease both; }
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .dash-card:nth-child(1) { animation-delay: .05s; }
  .dash-card:nth-child(2) { animation-delay: .12s; }
  .dash-card:nth-child(3) { animation-delay: .19s; }
</style>

<div class="w-full max-w-6xl mx-auto px-4 mt-8 animate-fade-in">
  <div class="glass-panel p-8">

    <div>
      <h2>Tableau de bord Client</h2>
      <p>Bienvenue, {{ $user->name }}. Que souhaitez-vous faire aujourd'hui ?</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      {{-- CARD 1 --}}
      <div class="dash-card">
        <div class="icon-badge icon-blue w-10 h-10 bg-sky-100 text-sky-600 rounded-lg flex items-center justify-center mb-4 text-xl">💊</div>
        <h3>Commander un médicament</h3>
        <p>Parcourez les pharmacies partenaires.</p>
        <a href="{{ route('client.catalogue') }}">
          <button>Voir le catalogue</button>
        </a>
      </div>

      {{-- CARD 2 --}}
      <div class="dash-card">
        <div class="icon-badge icon-green w-10 h-10 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center mb-4 text-xl">📦</div>
        <h3>Mes Commandes</h3>
        <p>Suivez vos livraisons en cours.</p>
        <a href="{{ route('orders.index') }}"
           class="btn-outline bg-sky-100 text-sky-700 hover:bg-sky-200 px-4 py-2 rounded-lg text-sm font-medium transition w-full text-center block">
          Consulter l'historique
        </a>
      </div>

      {{-- CARD 3 --}}
      <div class="dash-card">
        <div class="icon-badge icon-purple w-10 h-10 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-4 text-xl">👤</div>
        <h3>Mes Informations</h3>
        <p>Gérez votre adresse de livraison.</p>
        <a href="{{ route('client.profile') }}"
           class="btn-outline bg-sky-100 text-sky-700 hover:bg-sky-200 px-4 py-2 rounded-lg text-sm font-medium transition w-full">
          Mon Profil
        </a>
      </div>

    </div>
  </div>
</div>

@endsection