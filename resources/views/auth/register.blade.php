@extends('layouts.app')
@section('title', 'Inscription')

@section('content')
<div class="glass-panel w-full max-w-lg p-8 animate-fade-in relative overflow-hidden my-4">
    <div class="absolute -top-20 -left-20 w-64 h-64 bg-sky-200 rounded-full blur-3xl opacity-50 z-0"></div>
    <div class="absolute -bottom-10 -right-10 w-48 h-48 bg-sky-300 rounded-full blur-3xl opacity-50 z-0"></div>
    
    <div class="relative z-10">
        <h2 class="text-2xl font-bold text-center text-slate-800 mb-2 tracking-wide">Rejoignez E-Pharma</h2>
        <p class="text-center text-slate-500 text-sm mb-6">Inscrivez-vous en tant que client, pharmacie ou livreur</p>
        
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50/80 backdrop-blur text-red-600 rounded-xl border border-red-100 text-sm shadow-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-600 mb-1 ml-1">Nom Complet / Raison Sociale</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="input-premium" placeholder="Jean Dupont">
                </div>
                
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-medium text-slate-600 mb-1 ml-1">Adresse Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="input-premium" placeholder="nom@exemple.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-600 mb-1 ml-1">Mot de passe</label>
                    <input type="password" name="password" id="password" required class="input-premium" placeholder="••••••••">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-600 mb-1 ml-1">Confirmer mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="input-premium" placeholder="••••••••">
                </div>
                
                <div class="md:col-span-2 mt-2">
                    <label class="block text-sm font-medium text-slate-600 mb-2 ml-1">Je suis un...</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="client" class="peer sr-only" checked>
                            <div class="p-3 text-center bg-white/50 border border-sky-100 rounded-xl peer-checked:border-sky-500 peer-checked:bg-sky-50 peer-checked:text-sky-700 hover:bg-white transition-all shadow-sm">
                                <span class="font-semibold text-sm">Client</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="pharmacie" class="peer sr-only">
                            <div class="p-3 text-center bg-white/50 border border-sky-100 rounded-xl peer-checked:border-sky-500 peer-checked:bg-sky-50 peer-checked:text-sky-700 hover:bg-white transition-all shadow-sm">
                                <span class="font-semibold text-sm">Pharmacie</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="livreur" class="peer sr-only">
                            <div class="p-3 text-center bg-white/50 border border-sky-100 rounded-xl peer-checked:border-sky-500 peer-checked:bg-sky-50 peer-checked:text-sky-700 hover:bg-white transition-all shadow-sm">
                                <span class="font-semibold text-sm">Livreur</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full py-3 rounded-xl font-semibold mt-6 shadow-lg shadow-sky-500/30">
                Créer mon compte
            </button>
        </form>

        <div class="mt-8 text-center text-sm text-slate-500">
            Déjà inscrit ? <a href="{{ route('login') }}" class="text-sky-600 font-semibold hover:text-sky-800 transition-colors">Identifiez-vous</a>
        </div>
    </div>
</div>
@endsection
