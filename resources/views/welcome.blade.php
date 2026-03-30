@extends('layouts.app')
@section('title', 'L\'excellence au service de votre santé')

@section('content')
<div class="text-center w-full max-w-4xl mx-auto px-4 animate-fade-in relative z-10">
    <div class="inline-block px-4 py-1.5 rounded-full bg-sky-100/80 border border-sky-200 text-sky-700 font-semibold text-sm mb-6 shadow-sm backdrop-blur">
        Nouvelle plateforme de livraison en 2026
    </div>
    
    <h1 class="text-5xl md:text-6xl font-extrabold text-slate-800 tracking-tight leading-tight mb-6">
        Vos médicaments, <br/>
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-sky-600">livrés rapidement</span>.
    </h1>
    
    <p class="text-lg md:text-xl text-slate-500 mb-10 max-w-2xl mx-auto font-light leading-relaxed">
        Commandez auprès des pharmacies proches de chez vous et recevez vos traitements sans vous déplacer. Sécurisé, rapide et confidentiel.
    </p>
    
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        @auth
            <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : (Auth::user()->role === 'pharmacie' ? 'pharmacy.dashboard' : (Auth::user()->role === 'livreur' ? 'delivery.dashboard' : 'client.dashboard'))) }}" class="btn-primary px-8 py-4 rounded-xl text-lg font-semibold shadow-lg shadow-sky-500/30 flex items-center justify-center gap-2">
                Aller à mon Espace <span class="text-xl">→</span>
            </a>
        @else
            <a href="{{ route('register') }}" class="btn-primary px-8 py-4 rounded-xl text-lg font-semibold shadow-lg shadow-sky-500/30">
                Commencer maintenant
            </a>
            <a href="{{ route('login') }}" class="px-8 py-4 rounded-xl text-lg font-semibold bg-white text-slate-700 shadow border border-slate-100 hover:bg-slate-50 hover:text-sky-700 transition-all flex items-center justify-center">
                Espace Connexion
            </a>
        @endauth
    </div>

    <!-- Features -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-20 text-left">
        <div class="glass-panel p-6 shadow-sm hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-sky-100 rounded-xl flex items-center justify-center text-sky-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">Livraison Express</h3>
            <p class="text-slate-500 text-sm">Recevez vos médicaments en moins de 2 heures grâce à nos livreurs réactifs.</p>
        </div>
        <div class="glass-panel p-6 shadow-sm hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-sky-100 rounded-xl flex items-center justify-center text-sky-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">100% Sécurisé</h3>
            <p class="text-slate-500 text-sm">Toutes les pharmacies partenaires sont vérifiées et agrées par l'État.</p>
        </div>
        <div class="glass-panel p-6 shadow-sm hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-sky-100 rounded-xl flex items-center justify-center text-sky-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">Suivi en direct</h3>
            <p class="text-slate-500 text-sm">Suivez l'avancement de votre commande sur votre téléphone, pas à pas.</p>
        </div>
    </div>
</div>

<!-- Decorative background elements -->
<div class="fixed top-0 w-full h-full overflow-hidden pointer-events-none z-0">
    <div class="absolute top-1/4 -right-40 w-96 h-96 bg-sky-200 rounded-full blur-[100px] opacity-40"></div>
    <div class="absolute bottom-1/4 -left-40 w-96 h-96 bg-blue-200 rounded-full blur-[100px] opacity-40"></div>
</div>
@endsection
