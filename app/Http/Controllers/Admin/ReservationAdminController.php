<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationAdminController extends Controller
{
    public function index()
    {
        $reservations = Reservation::orderBy('reservation_time', 'asc')->get();

        return view('admin.reservations.index', compact('reservations'));
    }
}

