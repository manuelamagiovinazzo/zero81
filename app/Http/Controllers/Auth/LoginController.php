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
        return view('auth.login');
    }

    /**
     * Gestisce il login degli utenti.
     */
    public function login(Request $request)
    {
        // Validazione dei dati di login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Tentativo di login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Passiamo i due argomenti (Request e User) al metodo authenticated
            return $this->authenticated($request, Auth::user());
        }

        // Se il login fallisce, torna indietro con un errore
        return back()->with('error', 'Credenziali non valide.');
    }

    /**
     * Controlla il ruolo dopo il login e reindirizza l'utente.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->is_admin) {
            // Se l'utente è un admin, reindirizzalo alla dashboard admin
            return redirect()->route('admin.dashboard');
        }

        // Se l'utente non è un admin, reindirizzalo alla home
        return redirect()->route('home');
    }

    /**
     * Gestisce il logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
