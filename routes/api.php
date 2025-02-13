<?php

namespace App\Http\Controllers;
use App\Http\Controllers\BotController;

use Illuminate\Http\Request;

Route::post('/bot', [BotController::class, 'handleMessage']);
class BotController extends Controller
{
    public function handleMessage(Request $request)
    {
        $userMessage = strtolower($request->input('message'));

        // Fase 1: Scelta tra pizza o panuozzo
        if ($userMessage === 'start') {
            return response()->json([
                'message' => 'Vuoi una Pizza 🍕 o un Panuozzo 🥖?',
                'buttons' => ['Pizza', 'Panuozzo']
            ]);
        }

        // Fase 2: Scelta tra carne o vegetariano
        if ($userMessage === 'pizza') {
            return response()->json([
                'message' => 'Preferisci una pizza con Carne 🥩 o Vegetariana 🥦?',
                'buttons' => ['Carne', 'Vegetariana']
            ]);
        }

        // Fase 3: Se carne, chiediamo piccante o non piccante
        if ($userMessage === 'carne') {
            return response()->json([
                'message' => 'Vuoi una pizza piccante 🌶️ o non piccante ❄️?',
                'buttons' => ['Piccante', 'Non Piccante']
            ]);
        }

        // Risposte finali
        if ($userMessage === 'vegetariana') {
            return response()->json([
                'message' => 'Ecco le pizze vegetariane disponibili: Margherita, Marinara, Piennolo, Parmigiana.',
                'buttons' => ['Margherita', 'Marinara', 'Piennolo', 'Parmigiana']
            ]);
        }

        if ($userMessage === 'piccante') {
            return response()->json([
                'message' => 'Ecco le pizze piccanti disponibili: Diavola, La Calabrese.',
                'buttons' => ['Diavola', 'La Calabrese']
            ]);
        }

        if ($userMessage === 'non piccante') {
            return response()->json([
                'message' => 'Ecco le pizze non piccanti disponibili: Capricciosa, Prosciutto Crudo, Napoli, Romana.',
                'buttons' => ['Capricciosa', 'Prosciutto Crudo', 'Napoli', 'Romana']
            ]);
        }

        // Risposta di default
        return response()->json([
            'message' => 'Non ho capito la tua scelta. Scrivi "start" per iniziare.',
            'buttons' => ['Start']
        ]);
    }
}
