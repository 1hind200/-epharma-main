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
    --text-muted   : #8aa0b8;
    --border       : #cfe2f3;
    --radius-card  : 18px;
    --radius-btn   : 10px;
    --shadow-card  : 0 4px 24px rgba(26,127,207,.10);
    --shadow-hover : 0 8px 32px rgba(26,127,207,.18);
    --font         : 'DM Sans', sans-serif;
    --transition   : .22s;
  }

  body {
    font-family: var(--font);
    background: var(--bg-page);
    padding: 48px 20px;
  }

  .dashboard-wrapper {
    max-width: 1000px;
    margin: auto;
  }

  .glass-panel {
    background: rgba(255,255,255,0.75);
    border: 1.5px solid var(--border);
    border-radius: 24px;
    padding: 40px;
    box-shadow: var(--shadow-card);
  }

  .panel-header {
    margin-bottom: 30px;
  }

  .panel-header h2 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
  }

  .panel-header span {
    color: var(--primary);
  }

  .panel-header p {
    color: var(--text-muted);
  }

  /* 🔥 FIXED GRID */
  .dash-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
  }

  .dash-card {
    background: var(--bg-card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding: 26px;
    box-shadow: var(--shadow-card);
    transition: var(--transition);
  }

  .dash-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
  }

  .icon-badge {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    font-size: 1.3rem;
  }

  .icon-blue { background: var(--primary-light); }
  .icon-green { background: #d1fae5; }
  .icon-purple { background: #ede9fe; }
  .icon-red { background: #fee2e2; }

  .dash-card h3 {
    font-size: 1.1rem;
    margin-bottom: 8px;
  }

  .dash-card p {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin-bottom: 14px;
  }

  .btn-primary, .btn-outline {
    display: block;
    width: 100%;
    padding: 12px;
    border-radius: var(--radius-btn);
    text-align: center;
    text-decoration: none;
    font-weight: 600;
  }

  .btn-primary {
    background: var(--primary);
    color: white;
  }

  .btn-outline {
    background: var(--primary-light);
    color: var(--primary);
  }

</style>

<div class="dashboard-wrapper">

  <div class="glass-panel">

    <div class="panel-header">
      <h2>Tableau de bord <span>Client</span></h2>
      <p>Bienvenue, {{ $user->name }}</p>
    </div>

    <div class="dash-grid">

      <!-- CARD 1 -->
      <div class="dash-card">
        <div class="icon-badge icon-blue">💊</div>
        <h3>Commander un médicament</h3>
        <p>Parcourez les pharmacies partenaires.</p>
        <a href="{{ route('client.catalogue') }}" class="btn-primary">
          Voir le catalogue
        </a>
      </div>

      <!-- CARD 2 -->
      <div class="dash-card">
        <div class="icon-badge icon-green">📦</div>
        <h3>Mes Commandes</h3>
        <p>Suivez vos livraisons.</p>
        <a href="{{ route('orders.index') }}" class="btn-outline">
          Historique
        </a>
      </div>

      <!-- CARD 3 -->
      <div class="dash-card">
        <div class="icon-badge icon-purple">👤</div>
        <h3>Mes Informations</h3>
        <p>Gérez votre profil.</p>
        <a href="{{ route('client.profile') }}" class="btn-outline">
          Profil
        </a>
      </div>

      <!-- CARD 4 -->
      <div class="dash-card">
        <div class="icon-badge icon-red">📩</div>
        <h3>Besoin d'aide ?</h3>
        <p>Signaler un problème avec une commande</p>
        <a href="{{ route('orders.index') }}" class="btn-primary">
          Accéder aux commandes
        </a>
      </div>

    </div>

  </div>

</div>

@endsection