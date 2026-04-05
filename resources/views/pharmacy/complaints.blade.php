@extends('layouts.app')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

  /* 🔥 supprimer navbar/logo */
  nav, header, .navbar {
    display: none !important;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: #ddeef8;
    margin: 0;
    padding: 0;
  }

  /* container clean */
  main {
    display: flex;
    justify-content: center;
    padding: 60px 20px;
  }

  main > * {
    width: 100%;
    max-width: 700px;
  }

  h2 {
    text-align: center;
    color: #0f2744;
    margin-bottom: 25px;
  }

  /* cards */
  div[style*="border:1px solid"] {
    background: rgba(255,255,255,0.85) !important;
    border: 1px solid #cfe2f3 !important;
    border-radius: 16px !important;
    box-shadow: 0 6px 20px rgba(26,127,207,0.12);
    padding: 18px !important;
    margin-bottom: 15px !important;
    transition: 0.2s;
  }

  div[style*="border:1px solid"]:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(26,127,207,0.18);
  }

  strong {
    color: #1a7fcf !important;
    font-size: 0.95rem;
  }

  p {
    color: #4a6080;
    margin-top: 10px;
    line-height: 1.5;
  }

  small {
    color: #8aa0b8 !important;
    font-size: 0.8rem;
  }

</style>

<h2 style="font-size:24px; font-weight:bold; margin-bottom:20px;">
    📩 Réclamations clients
</h2>

@forelse($complaints as $c)

    <div style="border:1px solid #ccc; padding:15px; margin-bottom:10px; border-radius:10px;">

        <strong style="color:#0ea5e9;">
            Type: {{ $c->type }}
        </strong>

        <p style="margin-top:10px;">
            {{ $c->message }}
        </p>

        <small style="color:gray;">
            Client: {{ $c->client->name }}
        </small>

    </div>

@empty

    <p>Aucune réclamation pour le moment.</p>

@endforelse

@endsection