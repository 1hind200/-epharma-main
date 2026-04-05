@extends('layouts.app')
@section('title', 'Edit Medication')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

  /* 🔥 supprimer navbar complètement */
  nav, .navbar, header {
    display: none !important;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: #ddeef8;
    margin: 0;
    padding: 0;
  }

  /* 🔥 centrer parfaitement */
  body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }

  /* container automatique */
  body > * {
    width: 100%;
    max-width: 400px;
  }

  h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #0f2744;
    font-size: 1.8rem;
    font-weight: 700;
  }

  form {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(14px);
    padding: 25px;
    border-radius: 20px;
    border: 1px solid #cfe2f3;
    box-shadow: 0 10px 30px rgba(26,127,207,0.15);
  }

  input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 12px;
    border: 1.5px solid #cfe2f3;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.9rem;
    transition: 0.2s;
  }

  input:focus {
    outline: none;
    border-color: #1a7fcf;
    box-shadow: 0 0 0 2px rgba(26,127,207,0.15);
  }

  button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #1a7fcf, #60baf5);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
  }

  button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(26,127,207,0.25);
  }

</style>

<h2>Edit Medication</h2>

<form method="POST" action="{{ route('medications.update', $med->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $med->name }}"><br>
    <input type="text" name="price" value="{{ $med->price }}"><br>
    <input type="text" name="stock" value="{{ $med->stock }}"><br>

    <button type="submit">Update</button>
</form>

@endsection