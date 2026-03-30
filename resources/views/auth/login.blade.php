@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<div class="glass-panel w-full max-w-md p-8 animate-fade-in relative overflow-hidden">
    <div class="absolute -top-10 -right-10 w-40 h-40 bg-sky-200 rounded-full blur-3xl opacity-50 z-0"></div>
    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-sky-300 rounded-full blur-3xl opacity-50 z-0"></div>
    
    <div class="relative z-10">
        <h2 class="text-2xl font-bold text-center text-slate-800 mb-2 tracking-wide">Heureux de vous revoir</h2>
        <p class="text-center text-slate-500 text-sm mb-6">Connectez-vous pour accéder à votre espace</p>
        
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50/80 backdrop-blur text-red-600 rounded-xl border border-red-100 text-sm shadow-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-600 mb-1 ml-1">Adresse Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="input-premium" placeholder="nom@exemple.com">
            </div>
            
            <div>
                <label for="password" class="block text-sm font-medium text-slate-600 mb-1 ml-1">Mot de passe</label>
                <input type="password" name="password" id="password" required class="input-premium" placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between mt-2">
                <label class="flex items-center text-sm text-slate-500 cursor-pointer group">
                    <input type="checkbox" name="remember" class="mr-2 rounded text-sky-500 focus:ring-sky-400 border-slate-300 cursor-pointer"> 
                    <span class="group-hover:text-sky-700 transition">Se souvenir de moi</span>
                </label>
                <a href="#" class="text-sm text-sky-600 hover:text-sky-800 transition-colors font-medium">Oublié ?</a>
            </div>

            <button type="submit" class="btn-primary w-full py-3 rounded-xl font-semibold mt-4 shadow-lg shadow-sky-500/30">
                Se Connecter
            </button>
        </form>

        <div class="mt-8 text-center text-sm text-slate-500">
            Nouveau sur E-Pharma ? <a href="{{ route('register') }}" class="text-sky-600 font-semibold hover:text-sky-800 transition-colors">Créer un compte</a>
        </div>
    </div>
</div>
@endsection
