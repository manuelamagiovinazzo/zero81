<?php
namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    // Mostra il modulo di registrazione
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Gestisci la registrazione dell'utente
    public function register(Request $request)
    {
        // Validazione dei dati
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:8',
        ]);

        // Crea un nuovo utente nel database
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),  // Assicurati di fare l'hash della password
        ]);

        // Dopo la registrazione, fai il login dell'utente e redirigi
        auth()->login($user);

        return redirect('/');  // O la route che desideri
    }
}
