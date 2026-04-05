@extends('layouts.app')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

  /* 🔥 DESTROY NAVBAR */
  header,
  nav,
  .navbar,
  .topbar,
  [class*="nav"],
  [class*="header"] {
    display: none !important;
    height: 0 !important;
    overflow: hidden !important;
  }

  body {
    font-family: 'Inter', sans-serif;
    background: #eef6fc;
    margin: 0;
    padding: 0;
  }

  /* clean centering */
  main {
    display: flex;
    justify-content: center;
    padding: 60px 20px;
  }

  main > * {
    width: 100%;
    max-width: 500px;
  }

  h2 {
    text-align: center;
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f2744;
    margin-bottom: 25px;
  }

  div[style*="lightgreen"] {
    background: #d1fae5 !important;
    color: #065f46;
    border: 1px solid #a7f3d0;
    padding: 12px !important;
    border-radius: 10px;
    margin-bottom: 15px;
  }

  form {
    background: rgba(255,255,255,0.9);
    border: 1px solid #d0e6f5;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 6px 25px rgba(26,127,207,0.12);
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1.5px solid #d0e6f5;
    font-size: 0.9rem;
  }

  input:focus {
    outline: none;
    border-color: #1a7fcf;
    box-shadow: 0 0 0 2px rgba(26,127,207,0.15);
  }

  button {
    margin-top: 10px;
    padding: 12px;
    background: linear-gradient(135deg, #1a7fcf, #60baf5);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
  }

  button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(26,127,207,0.25);
  }

</style>

<h2>Mes Informations Pharmacie</h2>

@if(session('success'))
<div style="background:lightgreen;padding:10px;">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('pharmacy.profile.update') }}">
    @csrf

    <input type="text" name="name" value="{{ $pharmacy->name ?? '' }}">
    <input type="text" name="address" value="{{ $pharmacy->address ?? '' }}">
    <input type="text" name="phone" value="{{ $pharmacy->phone ?? '' }}">

    <button type="submit">Enregistrer</button>
</form>

@endsection