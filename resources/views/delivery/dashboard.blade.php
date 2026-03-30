@extends('layouts.app')
@section('title', 'Espace Livreur')

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 mt-8 animate-fade-in">
    <div class="glass-panel p-8 relative overflow-hidden">
        <div class="absolute -right-10 top-0 w-32 h-32 bg-sky-200 rounded-full blur-[80px] opacity-60"></div>
        <h2 class="text-3xl font-bold text-sky-800 mb-2 relative z-10">Interface Livreur</h2>
        <p class="text-slate-500 mb-8 relative z-10">Salut, {{ $user->name }}. Prêt pour la prochaine course ?</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
            <div class="bg-white/80 p-6 rounded-xl border border-sky-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-sky-100 text-sky-600 rounded-full flex items-center justify-center text-2xl">🛵</div>
                    <div>
                        <h3 class="text-xl font-semibold text-sky-700">Courses Disponibles</h3>
                        <p class="text-slate-500 text-sm">Commandes prêtes en pharmacie</p>
                    </div>
                </div>
                <button class="btn-primary w-full py-3 rounded-lg text-sm font-medium mt-2">Rechercher des livraisons</button>
            </div>
            
            <div class="bg-white/80 p-6 rounded-xl border border-emerald-100 shadow-sm hover:shadow-md transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-2xl">📍</div>
                    <div>
                        <h3 class="text-xl font-semibold text-emerald-700">Course(s) en cours</h3>
                        <p class="text-slate-500 text-sm">Vos livraisons actuelles</p>
                    </div>
                </div>
                <button class="bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 w-full py-3 rounded-lg text-sm font-medium mt-2 transition">Mettre à jour le statut</button>
            </div>
        </div>
    </div>
</div>
@endsection
