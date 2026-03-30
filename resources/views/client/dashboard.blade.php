@extends('layouts.app')
@section('title', 'Espace Client')

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 mt-8 animate-fade-in">
    <div class="glass-panel p-8">
        <h2 class="text-3xl font-bold text-sky-800 mb-2">Tableau de bord Client</h2>
        <p class="text-slate-500 mb-8">Bienvenue, {{ $user->name }}. Que souhaitez-vous faire aujourd'hui ?</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white/80 p-6 rounded-xl border border-sky-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-sky-100 text-sky-600 rounded-lg flex items-center justify-center mb-4 text-xl">💊</div>
                <h3 class="text-xl font-semibold text-sky-700 mb-2">Commander un médicament</h3>
                <p class="text-slate-500 text-sm mb-4">Parcourez les pharmacies partenaires.</p>
               <a href="{{ route('client.catalogue') }}">
    <button>Voir le catalogue</button>
</a>
            </div>
            
            <div class="bg-white/80 p-6 rounded-xl border border-sky-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center mb-4 text-xl">📦</div>
                <h3 class="text-xl font-semibold text-sky-700 mb-2">Mes Commandes</h3>
                <p class="text-slate-500 text-sm mb-4">Suivez vos livraisons en cours.</p>
            <a href="{{ route('orders.index') }}" 
   class="bg-sky-100 text-sky-700 hover:bg-sky-200 px-4 py-2 rounded-lg text-sm font-medium transition w-full text-center block">
    Consulter l'historique
</a>
            </div>
            
            <div class="bg-white/80 p-6 rounded-xl border border-sky-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-4 text-xl">👤</div>
                <h3 class="text-xl font-semibold text-sky-700 mb-2">Mes Informations</h3>
                <p class="text-slate-500 text-sm mb-4">Gérez votre adresse de livraison.</p>
                <button class="bg-sky-100 text-sky-700 hover:bg-sky-200 px-4 py-2 rounded-lg text-sm font-medium transition w-full">Mon Profil</button>
            </div>
        </div>
    </div>
</div>
@endsection
