<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Le URI che dovrebbero essere escluse dalla verifica CSRF.
     *
     * @var array
     */
    protected $except = [
        '/botman' // Escludiamo questa route dal controllo CSRF
    ];
}
