@extends('layouts.app')
@section('title', 'Espace Pharmacie')

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 mt-8 animate-fade-in">
    <div class="glass-panel p-8">
        <h2 class="text-3xl font-bold text-sky-800 mb-2">Tableau de bord Pharmacie</h2>
        <p class="text-slate-500 mb-8">Bonjour, {{ $user->name }}. Gérez vos ventes et vos stocks.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white/80 p-6 rounded-xl border border-sky-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mb-4 text-xl">🏥</div>
                <h3 class="text-xl font-semibold text-sky-700 mb-2">Ma Pharmacie</h3>
                <p class="text-slate-500 text-sm mb-4">Configurer les informations (adresse, nom).</p>
                <button class="btn-primary px-4 py-2 rounded-lg text-sm font-medium w-full">Modifier</button>
            </div>
            
            <div class="bg-white/80 p-6 rounded-xl border border-sky-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4 text-xl">💊</div>
                <h3 class="text-xl font-semibold text-sky-700 mb-2">Catalogue Médicaments</h3>
                <p class="text-slate-500 text-sm mb-4">Ajouter ou modifier des produits.</p>
                <a href="{{ url('/pharmacy/medications') }}">
                <button>Gérer le stock</button>
</a>
            </div>
            
            <div class="bg-white/80 p-6 rounded-xl border border-sky-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center mb-4 text-xl">🛒</div>
                <h3 class="text-xl font-semibold text-sky-700 mb-2">Commandes à Traiter</h3>
                <p class="text-slate-500 text-sm mb-4">Préparer les commandes client pour les livreurs.</p>
                <button class="bg-sky-100 text-sky-700 hover:bg-sky-200 px-4 py-2 rounded-lg text-sm font-medium transition w-full">Voir les commandes</button>
            </div>
        </div>
    </div>
</div>
@endsection
