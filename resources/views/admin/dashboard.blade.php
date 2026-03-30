@extends('layouts.app')
@section('title', 'Administration')

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 mt-8 animate-fade-in">
    <div class="glass-panel p-8">
        <h2 class="text-3xl font-bold text-slate-800 mb-2">Panel d'Administration</h2>
        <p class="text-slate-500 mb-8">Bonjour Administrateur ({{ $user->name }}). Vue globale sur la plateforme E-Pharma.</p>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white/80 p-4 rounded-xl border border-sky-100 shadow-sm">
                <p class="text-slate-500 text-sm font-medium">Clients Inscrits</p>
                <p class="text-3xl font-bold text-sky-600 mt-1">24</p>
            </div>
            <div class="bg-white/80 p-4 rounded-xl border border-indigo-100 shadow-sm">
                <p class="text-slate-500 text-sm font-medium">Pharmacies Partenaires</p>
                <p class="text-3xl font-bold text-indigo-600 mt-1">8</p>
            </div>
            <div class="bg-white/80 p-4 rounded-xl border border-emerald-100 shadow-sm">
                <p class="text-slate-500 text-sm font-medium">Livreurs Actifs</p>
                <p class="text-3xl font-bold text-emerald-600 mt-1">12</p>
            </div>
            <div class="bg-white/80 p-4 rounded-xl border border-amber-100 shadow-sm">
                <p class="text-slate-500 text-sm font-medium">Commandes Totales</p>
                <p class="text-3xl font-bold text-amber-600 mt-1">156</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white/70 p-6 rounded-xl border border-sky-50 shadow-sm relative overflow-hidden group">
                <div class="absolute right-0 top-0 w-20 h-full bg-gradient-to-l from-sky-100 opacity-50"></div>
                <h3 class="text-xl font-bold text-slate-800 mb-2 relative z-10">Gestion des Utilisateurs</h3>
                <p class="text-slate-500 text-sm mb-4 relative z-10">Approuvez, bloquez ou supprimez des comptes pharmacies et livreurs.</p>
                <button class="btn-primary px-5 py-2 rounded-lg text-sm font-medium shadow-sm relative z-10">Accéder</button>
            </div>
            
            <div class="bg-white/70 p-6 rounded-xl border border-sky-50 shadow-sm relative overflow-hidden group">
                <div class="absolute right-0 top-0 w-20 h-full bg-gradient-to-l from-sky-100 opacity-50"></div>
                <h3 class="text-xl font-bold text-slate-800 mb-2 relative z-10">Vue des Commandes</h3>
                <p class="text-slate-500 text-sm mb-4 relative z-10">Superviser l'ensemble des transactions (lecture seule).</p>
                <button class="bg-sky-100 text-sky-700 hover:bg-sky-200 px-5 py-2 rounded-lg text-sm font-medium shadow-sm relative z-10 transition">Surveiller</button>
            </div>
        </div>
    </div>
</div>
@endsection
