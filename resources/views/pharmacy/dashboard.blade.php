@extends('layouts.app')
@section('title', 'Espace Pharmacie')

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
    --radius       : 18px;
    --shadow       : 0 6px 30px rgba(26,127,207,.12);
    --font         : 'DM Sans', sans-serif;
  }

  body {
    font-family: var(--font);
    background: var(--bg-page);
    padding: 60px 20px;
  }

  .dashboard-wrapper {
    max-width: 1100px;
    margin: auto;
  }

  .glass-panel {
    background: rgba(255,255,255,0.9);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 50px;
    box-shadow: var(--shadow);
  }

  .panel-header {
    margin-bottom: 40px;
    text-align: center;
  }

  .panel-header h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--text-dark);
  }

  .panel-header span {
    color: var(--primary);
  }

  .panel-header p {
    color: var(--text-muted);
    margin-top: 5px;
  }

  /* 🔥 GRID */
  .dash-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    justify-items: center;
  }

  .dash-card {
    width: 100%;
    max-width: 420px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 32px;
    box-shadow: 0 6px 20px rgba(26,127,207,.1);
    transition: 0.25s;
  }

  .dash-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 35px rgba(26,127,207,.2);
  }

  /* 🔥 3rd card centered below */
  .dash-card:nth-child(3) {
    grid-column: 1 / -1;
    max-width: 500px;
  }

  .dash-card h3 {
    font-size: 1.3rem;
    margin-bottom: 12px;
  }

  .dash-card p {
    font-size: 1rem;
    color: var(--text-muted);
    margin-bottom: 20px;
  }

  .btn {
    display: block;
    padding: 14px;
    text-align: center;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
  }

  .btn-primary {
    background: var(--primary);
    color: white;
  }

  .btn-primary:hover {
    background: var(--primary-dark);
  }

  .btn-outline {
    background: var(--primary-light);
    color: var(--primary);
  }

</style>

<div class="dashboard-wrapper">

  <div class="glass-panel">

    <div class="panel-header">
      <h2>Tableau de bord <span>Pharmacie</span></h2>
      <p>Bonjour, {{ $user->name }}</p>
    </div>

    <div class="dash-grid">

      <div class="dash-card">
        <h3>🏥 Ma Pharmacie</h3>
        <p>Gérer les informations</p>
        <a href="{{ route('pharmacy.profile') }}" class="btn btn-outline">
          Modifier
        </a>
      </div>

      <div class="dash-card">
        <h3>💊 Médicaments</h3>
        <p>Gérer le stock</p>
        <a href="{{ url('/pharmacy/medications') }}" class="btn btn-primary">
          Ouvrir
        </a>
      </div>

      <div class="dash-card">
        <h3>🛒 Commandes</h3>
        <p>Voir les commandes</p>
        <a href="{{ route('pharmacy.orders') }}" class="btn btn-outline">
          Voir
        </a>
      </div>

    </div>

  </div>

</div>

@endsection