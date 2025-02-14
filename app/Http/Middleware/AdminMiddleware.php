<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            if (Auth::user()->is_admin == 1) {
                return $next($request);  // Se è admin, continua
            } else {
                return redirect()->route('user.dashboard');  // Se non è admin, reindirizza alla dashboard utente
            }
        }

        return redirect()->route('login');  // Se non è loggato, reindirizza alla pagina di login
    }
}
