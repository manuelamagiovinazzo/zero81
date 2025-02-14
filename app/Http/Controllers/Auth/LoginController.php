<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');  // Modifica questo percorso in base alla tua vista di login
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->is_admin) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Credenziali non valide']);
    }

    public function logout(Request $request)
{
    Auth::logout();  // Effettua il logout dell'utente
    $request->session()->invalidate();  // Invalida la sessione
    $request->session()->regenerateToken();  // Rigenera il token CSRF

    return redirect('/login');  // Reindirizza alla pagina di login
}

}
