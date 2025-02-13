<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import necessario

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Controllo se l'utente è admin
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Accesso negato');
        }

        return view('admin.dashboard');
    }
}

