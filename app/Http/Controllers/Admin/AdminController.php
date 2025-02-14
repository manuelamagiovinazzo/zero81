<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Metodo per mostrare la dashboard degli admin
    public function index()
    {
        // Puoi passare delle informazioni alla vista della dashboard admin, come ordini, prenotazioni, etc.
        return view('admin.dashboard');
    }

    // Aggiungi altre funzioni per le funzionalità admin (es. gestione utenti, gestione ordini, etc.)
}
