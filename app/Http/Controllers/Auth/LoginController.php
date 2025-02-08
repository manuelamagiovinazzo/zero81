<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Mostra la pagina di login per gli amministratori.
     */
    public function showLoginForm()
    {
        return view('auth.login'); // Assicurati che esista `resources/views/auth/login.blade.php`
    }

    /**
     * Gestisce il login degli amministratori.
     */
    public function login(Request $request)
    {
        // Validazione dei dati di login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Tentativo di login con le credenziali fornite
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->route('admin.orders'); // Reindirizza alla pagina degli ordini
        }

        // Se il login fallisce, torna indietro con un errore
        return back()->with('error', 'Credenziali non valide.');
    }

    /**
     * Gestisce il logout dell'admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login'); // Reindirizza alla pagina di login admin
    }
}
