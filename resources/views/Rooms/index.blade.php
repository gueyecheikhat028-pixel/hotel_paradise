<x-guest-app>
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Filtres -->
        <aside class="w-full md:w-64 bg-white p-4 rounded-lg shadow h-fit">
            <h3 class="font-semibold mb-4">Filtres</h3>
            <form method="GET" action="{{ route('rooms.index') }}" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Recherche</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Catégorie</label>
                    <select name="category" class="w-full rounded border-gray-300">
                        <option value="">Toutes</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Prix min</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                           class="w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Prix max</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                           class="w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Personnes (min)</label>
                    <input type="number" name="capacity" value="{{ request('capacity') }}"
                           class="w-full rounded border-gray-300">
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded">
                    Filtrer
                </button>
                <a href="{{ route('rooms.index') }}" class="block text-center text-sm text-gray-500 mt-2">
                    Réinitialiser
                </a>
            </form>
        </aside>

        <!-- Résultats -->
        <div class="flex-1">
            <h1 class="text-2xl font-bold mb-6">{{ $rooms->total() }} chambre(s) trouvée(s)</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($rooms as $room)
                    @include('rooms.partials.card', ['room' => $room])
                @empty
                    <p class="text-gray-500 col-span-3">Aucune chambre ne correspond à votre recherche.</p>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $rooms->links() }}
            </div>
        </div>
    </div>
</x-guest-app>