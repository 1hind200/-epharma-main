<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Pharma - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-blue: #0ea5e9; /* Sky blue 500 */
            --secondary-blue: #e0f2fe; /* Sky blue 100 */
            --dark-blue: #0369a1; /* Sky blue 700 */
        }
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 10px 25px rgba(14, 165, 233, 0.1);
            border-radius: 1.25rem;
        }
        .btn-primary {
            background: linear-gradient(to right, var(--primary-blue), var(--dark-blue));
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(14, 165, 233, 0.5);
        }
        .input-premium {
            background: rgba(248, 250, 252, 0.8);
            border: 1px solid #bae6fd;
            transition: all 0.3s ease;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            width: 100%;
        }
        .input-premium:focus {
            background: white;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
            outline: none;
        }
        .premium-nav {
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid rgba(14, 165, 233, 0.15);
            backdrop-filter: blur(12px);
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="premium-nav sticky top-0 z-50 py-4 px-6 md:px-12 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2 group cursor-pointer">
            <span class="text-3xl font-bold text-sky-600 tracking-tight transition-transform group-hover:scale-105">E-Pharma</span>
            <span class="bg-sky-100 text-sky-700 text-xs px-2 py-1 rounded-full font-medium shadow-sm">Santé & Livraison</span>
        </a>
        <div class="flex gap-4 items-center">
            @auth
                <span class="text-sm font-medium text-slate-500 mr-2">Bonjour, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sky-700 hover:text-sky-900 font-medium transition-colors">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-sky-700 hover:text-sky-900 font-medium transition-colors py-2">Connexion</a>
                <a href="{{ route('register') }}" class="btn-primary px-5 py-2 rounded-lg font-medium tracking-wide">Créer un compte</a>
            @endauth
        </div>
    </nav>

    <main class="flex-grow flex flex-col justify-center py-10 px-4 items-center">
       
    @yield('content')
      
    </main>

    <footer class="bg-white/40 backdrop-blur-sm py-6 text-center text-slate-500 text-sm mt-auto border-t border-sky-100">
        &copy; {{ date('Y') }} E-Pharma. Tous droits réservés. L'excellence au service de votre santé.
    </footer>
</body>
</html>
