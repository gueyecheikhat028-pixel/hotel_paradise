<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $available = Room::where('status', 'disponible')->latest()->take(6)->get();

        $popular = Room::withCount('reservations')
            ->orderByDesc('reservations_count')
            ->take(6)
            ->get();

        $categories = RoomCategory::withCount('rooms')->get();

        return view('home', compact('available', 'popular', 'categories'));
    }
}
