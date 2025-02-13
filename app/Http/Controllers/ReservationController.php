<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function index()
    {
        return view('reservations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'reservation_time' => 'required|date|after:now',
            'guests' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);
    
        // Salvataggio manuale per vedere se ci sono errori
        $reservation = new \App\Models\Reservation();
        $reservation->name = $request->name;
        $reservation->phone = $request->phone;
        $reservation->reservation_time = $request->reservation_time;
        $reservation->guests = $request->guests;
        $reservation->notes = $request->notes;
        $reservation->save();
    
        return redirect()->route('reservations.create')->with('success', 'Prenotazione effettuata con successo!');
    }
}
