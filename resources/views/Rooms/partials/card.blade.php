<div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
    <a href="{{ route('rooms.show', $room) }}">
        <img src="{{ $room->image ? asset('storage/'.$room->image) : 'https://placehold.co/400x250?text=Chambre' }}"
             alt="{{ $room->name }}" class="w-full h-48 object-cover">
    </a>
    <div class="p-4">
        <div class="flex justify-between items-start mb-2">
            <a href="{{ route('rooms.show', $room) }}">
                <h3 class="font-semibold text-lg hover:text-indigo-600">{{ $room->name }}</h3>
            </a>
            <span class="text-xs px-2 py-1 rounded {{ $room->status === 'disponible' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $room->status === 'disponible' ? 'Disponible' : 'Occupée' }}
            </span>
        </div>
        <p class="text-gray-500 text-sm mb-2">{{ $room->category->name ?? '' }} · {{ $room->capacity }} pers.</p>
        <p class="text-indigo-600 font-bold mb-3">{{ number_format($room->price) }} FCFA / nuit</p>

        @if ($room->status === 'disponible')
            @auth
                <a href="{{ route('reservations.create', $room) }}"
                   class="block text-center bg-indigo-600 text-white py-2 rounded font-semibold hover:bg-indigo-700">
                    Réserver
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="block text-center bg-gray-200 text-gray-700 py-2 rounded font-semibold">
                    Se connecter pour réserver
                </a>
            @endauth
        @endif
    </div>
</div>