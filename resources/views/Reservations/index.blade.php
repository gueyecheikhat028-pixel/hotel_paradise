<x-guest-app>
    <h1 class="text-2xl font-bold mb-6">Mes réservations</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($reservations as $reservation)
            <div class="bg-white shadow rounded-lg p-6 flex flex-col md:flex-row justify-between md:items-center gap-4">
                <div>
                    <h2 class="font-semibold text-lg">{{ $reservation->room->name }}</h2>
                    <p class="text-gray-500 text-sm">
                        Du {{ $reservation->check_in->format('d/m/Y') }} au {{ $reservation->check_out->format('d/m/Y') }}
                        · {{ $reservation->nights }} nuit(s)
                    </p>
                    <p class="text-indigo-600 font-bold mt-1">{{ number_format($reservation->total_price) }} FCFA</p>
                </div>

                <div class="flex items-center gap-3">
                    @php
                        $statusColors = [
                            'en_attente' => 'bg-yellow-100 text-yellow-700',
                            'confirmee' => 'bg-green-100 text-green-700',
                            'refusee' => 'bg-red-100 text-red-700',
                            'annulee' => 'bg-gray-200 text-gray-600',
                            'terminee' => 'bg-blue-100 text-blue-700',
                        ];
                        $statusLabels = [
                            'en_attente' => 'En attente',
                            'confirmee' => 'Confirmée',
                            'refusee' => 'Refusée',
                            'annulee' => 'Annulée',
                            'terminee' => 'Terminée',
                        ];
                    @endphp
                    <span class="text-xs px-3 py-1 rounded {{ $statusColors[$reservation->status] }}">
                        {{ $statusLabels[$reservation->status] }}
                    </span>

                    @if (in_array($reservation->status, ['en_attente', 'confirmee']) && $reservation->check_in->isFuture())
                        <form method="POST" action="{{ route('reservations.cancel', $reservation) }}"
                              onsubmit="return confirm('Annuler cette réservation ?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm text-red-600 hover:underline">Annuler</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-500">Vous n'avez aucune réservation pour le moment.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $reservations->links() }}
    </div>
</x-guest-app>