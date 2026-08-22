<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function create(Room $room)
    {
        return view('reservations.create', compact('room'));
    }

    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'capacity' => 'required|integer|min:1|max:' . $room->capacity,
        ]);

        // Vérifier le chevauchement de dates pour cette chambre
        $overlap = Reservation::where('room_id', $room->id)
            ->whereIn('status', ['en_attente', 'confirmee'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('check_in', [$validated['check_in'], $validated['check_out']])
                    ->orWhereBetween('check_out', [$validated['check_in'], $validated['check_out']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('check_in', '<=', $validated['check_in'])
                          ->where('check_out', '>=', $validated['check_out']);
                    });
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors([
                'check_in' => 'Cette chambre est déjà réservée sur cette période.',
            ])->withInput();
        }

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $nights * $room->price;

        Reservation::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'nights' => $nights,
            'total_price' => $totalPrice,
            'status' => 'en_attente',
        ]);

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation créée avec succès, en attente de confirmation.');
    }

    public function index()
    {
        $reservations = auth()->user()->reservations()
            ->with('room')
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function cancel(Reservation $reservation)
    {
        // Sécurité : un utilisateur ne peut annuler que ses propres réservations
        abort_if($reservation->user_id !== auth()->id(), 403);

        // Contrainte du cahier des charges : annulable seulement si check_in pas encore dépassé
        if ($reservation->check_in->isPast()) {
            return back()->withErrors(['error' => 'Impossible d\'annuler : la date d\'arrivée est déjà passée.']);
        }

        $reservation->update(['status' => 'annulee']);

        return back()->with('success', 'Réservation annulée.');
    }
}
