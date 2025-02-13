<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    // Mostra il form di login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Gestisce il login
    public function login(Request $request)
    {
        // Validazione dei dati di login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Tentativo di login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Se l'utente è un admin, lo reindirizziamo alla dashboard admin
            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard');
            }

            // Se non è admin, lo reindirizziamo a un'altra pagina o errore
            return redirect()->route('home');
        }

        // Se il login fallisce
        return back()->withErrors(['email' => 'Le credenziali non sono corrette.']);
    }

    // Gestisce il logout
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
