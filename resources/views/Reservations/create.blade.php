<x-guest-app>
    <div class="max-w-xl mx-auto bg-white shadow rounded-lg p-8">
        <h1 class="text-2xl font-bold mb-2">Réserver : {{ $room->name }}</h1>
        <p class="text-gray-500 mb-6">{{ number_format($room->price) }} FCFA / nuit · {{ $room->capacity }} personnes max</p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('reservations.store', $room) }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Date d'arrivée</label>
                <input type="date" name="check_in" id="check_in" required
                       min="{{ now()->format('Y-m-d') }}"
                       value="{{ old('check_in') }}"
                       class="w-full rounded border-gray-300">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Date de départ</label>
                <input type="date" name="check_out" id="check_out" required
                       value="{{ old('check_out') }}"
                       class="w-full rounded border-gray-300">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Nombre de personnes</label>
                <input type="number" name="capacity" min="1" max="{{ $room->capacity }}" required
                       value="{{ old('capacity', 1) }}"
                       class="w-full rounded border-gray-300">
            </div>

            <div class="bg-gray-50 rounded p-4 mb-6">
                <div class="flex justify-between text-sm mb-1">
                    <span>Nombre de nuits</span>
                    <span id="nights-display">0</span>
                </div>
                <div class="flex justify-between font-bold">
                    <span>Prix total estimé</span>
                    <span id="total-display">0 FCFA</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Le prix final est calculé et vérifié côté serveur.</p>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700">
                Confirmer la réservation
            </button>
        </form>
    </div>

    <script>
        const pricePerNight = {{ $room->price }};
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        const nightsDisplay = document.getElementById('nights-display');
        const totalDisplay = document.getElementById('total-display');

        function updatePrice() {
            const checkIn = new Date(checkInInput.value);
            const checkOut = new Date(checkOutInput.value);

            if (checkInInput.value && checkOutInput.value && checkOut > checkIn) {
                const nights = Math.round((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                nightsDisplay.textContent = nights;
                totalDisplay.textContent = (nights * pricePerNight).toLocaleString('fr-FR') + ' FCFA';
            } else {
                nightsDisplay.textContent = '0';
                totalDisplay.textContent = '0 FCFA';
            }
        }

        checkInInput.addEventListener('change', function () {
            checkOutInput.min = checkInInput.value;
            updatePrice();
        });
        checkOutInput.addEventListener('change', updatePrice);
    </script>
</x-guest-app>