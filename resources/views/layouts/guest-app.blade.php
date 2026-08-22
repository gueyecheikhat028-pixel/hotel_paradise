<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Paradise Hôtel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">Paradise Hôtel</a>
            <div class="flex gap-4 items-center">
                <a href="{{ route('rooms.index') }}" class="text-gray-700 hover:text-indigo-600">Chambres</a>
                @auth
                    <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-indigo-600">Mes réservations</a>
                    <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-indigo-600">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-gray-700 hover:text-red-600">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Connexion</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">S'inscrire</a>
                @endauth
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>