<x-guest-app>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <img src="{{ $room->image ? asset('storage/'.$room->image) : 'https://placehold.co/600x400?text=Chambre' }}"
                 alt="{{ $room->name }}" class="w-full rounded-lg shadow">
        </div>

        <div>
            <div class="flex justify-between items-start mb-2">
                <h1 class="text-3xl font-bold">{{ $room->name }}</h1>
                <span class="text-sm px-3 py-1 rounded {{ $room->status === 'disponible' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $room->status === 'disponible' ? 'Disponible' : 'Occupée' }}
                </span>
            </div>

            <p class="text-gray-500 mb-4">{{ $room->category->name ?? '' }} · N° {{ $room->number }} · {{ $room->capacity }} personnes max</p>

            <p class="text-2xl font-bold text-indigo-600 mb-6">{{ number_format($room->price) }} FCFA / nuit</p>

            <p class="text-gray-700 mb-8">{{ $room->description }}</p>

            @if ($room->status === 'disponible')
                @auth
                    <a href="{{ route('reservations.create', $room) }}"
                       class="block text-center bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700">
                        Réserver cette chambre
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="block text-center bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold">
                        Connectez-vous pour réserver
                    </a>
                @endauth
            @else
                <p class="text-center bg-gray-100 text-gray-500 py-3 rounded-lg">
                    Cette chambre n'est pas disponible actuellement
                </p>
            @endif
        </div>
    </div>
</x-guest-app>