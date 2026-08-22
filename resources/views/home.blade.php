<x-guest-app>
    <!-- Barre de recherche -->
    <div class="bg-indigo-600 rounded-lg p-8 mb-10 text-white">
        <h1 class="text-3xl font-bold mb-4">Trouvez votre chambre idéale</h1>
        <form action="{{ route('rooms.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" placeholder="Rechercher une chambre..."
                   class="flex-1 rounded px-4 py-2 text-gray-900">
            <button type="submit" class="bg-white text-indigo-600 px-6 py-2 rounded font-semibold">
                Rechercher
            </button>
        </form>
    </div>

    <!-- Catégories -->
    <h2 class="text-2xl font-bold mb-4">Catégories</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        @foreach ($categories as $category)
            <a href="{{ route('rooms.index', ['category' => $category->id]) }}"
               class="bg-white shadow rounded p-4 text-center hover:shadow-lg transition">
                <p class="font-semibold">{{ $category->name }}</p>
                <p class="text-sm text-gray-500">{{ $category->rooms_count }} chambre(s)</p>
            </a>
        @endforeach
    </div>

    <!-- Chambres disponibles -->
    <h2 class="text-2xl font-bold mb-4">Chambres disponibles</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        @foreach ($available as $room)
            @include('rooms.partials.card', ['room' => $room])
        @endforeach
    </div>

    <!-- Chambres populaires -->
    <h2 class="text-2xl font-bold mb-4">Chambres populaires</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($popular as $room)
            @include('rooms.partials.card', ['room' => $room])
        @endforeach
    </div>
</x-guest-app>