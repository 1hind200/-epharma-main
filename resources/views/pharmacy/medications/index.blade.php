@extends('layouts.app')
@section('title', 'Medications')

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

  /* 🔥 hide navbar */
  nav, header, .navbar {
    display: none !important;
  }

  body {
    font-family: var(--font);
    background: var(--bg-page);
    margin: 0;
    padding: 40px 20px;
  }

  /* container */
  .container {
    max-width: 600px;
    margin: auto;
  }

  /* card principale */
  .main-card {
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(14px);
    border-radius: 20px;
    padding: 30px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    color: var(--text-dark);
    font-size: 1.8rem;
    font-weight: 700;
  }

  /* bouton add */
  a[href*="create"] {
    display: block;
    width: fit-content;
    margin: 0 auto 25px;
    padding: 10px 18px;
    background: var(--primary);
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
  }

  a[href*="create"]:hover {
    background: var(--primary-dark);
  }

  /* items */
  p {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 14px;
    border-radius: 12px;
    border: 1px solid var(--border);
    margin-bottom: 12px;
  }

  /* actions */
  p span:last-child {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  a[href*="edit"] {
    color: var(--primary);
    font-weight: 600;
  }

  form {
    display: inline;
  }

  button {
    padding: 6px 12px;
    background: #fee2e2;
    color: #dc2626;
    border: none;
    border-radius: 8px;
    cursor: pointer;
  }

  button:hover {
    background: #fecaca;
  }

</style>

<div class="container">

  <div class="main-card">

    <h2>Medications</h2>

    <a href="{{ route('medications.create') }}">Add Medication</a>

    @foreach($medications as $med)
        <p>
            <span>
              {{ $med->name }} - {{ $med->price }} DH
            </span>

            <span>
              <a href="{{ route('medications.edit', $med->id) }}">Edit</a>

              <form method="POST" action="{{ route('medications.destroy', $med->id) }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit">Delete</button>
              </form>
            </span>
        </p>
    @endforeach

  </div>

</div>

@endsection