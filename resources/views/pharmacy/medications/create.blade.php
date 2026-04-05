@extends('layouts.app')
@section('title', 'Ajouter Médicament')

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
    --radius       : 16px;
    --shadow       : 0 6px 25px rgba(26,127,207,.12);
    --font         : 'DM Sans', sans-serif;
  }

  /* 🔥 cacher navbar */
  nav,
  .navbar,
  header {
    display: none !important;
  }

  body {
    font-family: var(--font);
    background: var(--bg-page);
    padding: 40px 20px;
  }

  .container {
    max-width: 600px;
    margin: auto;
  }

  .form-card {
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(14px);
    border-radius: 20px;
    padding: 30px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
  }

  .form-header {
    margin-bottom: 25px;
  }

  .form-header h2 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-dark);
  }

  .form-header span {
    color: var(--primary);
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1.5px solid var(--border);
    font-family: var(--font);
    font-size: 0.9rem;
    transition: 0.2s;
  }

  .form-group input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(26,127,207,0.15);
  }

  .btn-submit {
    width: 100%;
    padding: 12px;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
  }

  .btn-submit:hover {
    background: var(--primary-dark);
  }

</style>

<div class="container">

  <div class="form-card">

    <div class="form-header">
      <h2>Ajouter un <span>Médicament</span></h2>
    </div>

    <form method="POST" action="{{ route('medications.store') }}">
      @csrf

      <div class="form-group">
        <input type="text" name="name" placeholder="Nom du médicament">
      </div>

      <div class="form-group">
        <input type="text" name="price" placeholder="Prix">
      </div>

      <div class="form-group">
        <input type="text" name="stock" placeholder="Stock">
      </div>

      <div class="form-group">
        <input type="text" name="description" placeholder="Description">
      </div>

      <button type="submit" class="btn-submit">
        Enregistrer
      </button>

    </form>

  </div>

</div>

@endsection