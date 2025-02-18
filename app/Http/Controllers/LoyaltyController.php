<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class LoyaltyController extends Controller
{
    // Funzione per visualizzare la tessera fedeltà
    public function show()
    {
        // Ottieni l'utente autenticato
        $user = auth()->user();

        // Somma i soldi spesi da quest'utente attraverso gli ordini
        $totalSpent = $user->orders->reduce(function ($carry, $order) {
            // Decodifica i dettagli dell'ordine (assumendo che siano in formato JSON)
            $items = json_decode($order->details);
            
            // Somma i prezzi dei singoli prodotti in ogni ordine
            return $carry + collect($items)->sum('price');
        }, 0);

        // Calcola il progresso in base ai soldi spesi (esempio: max 200€ per il 100% di progresso)
        $progress = min(100, ($totalSpent / 200) * 100);  // Se l'utente ha speso più di 200€, avrà il 100%

        // Calcola il livello fedeltà in base ai soldi spesi
        $level = $this->calculateLoyaltyLevel($totalSpent);

        // Calcola il bonus a seconda dei soldi spesi
        $bonus = $this->getBonus($totalSpent);

        // Passa le informazioni alla vista
        return view('loyalty-card', [
            'totalSpent' => $totalSpent,
            'progress' => $progress,
            'level' => $level,
            'bonus' => $bonus,
        ]);
    }

    // Funzione per calcolare il livello fedeltà
    private function calculateLoyaltyLevel($totalSpent)
    {
        if ($totalSpent >= 70) {
            return 'Top Fan';
        } elseif ($totalSpent >= 50) {
            return 'Cliente Affezionato';
        } else {
            return 'Nuovo Arrivato';
        }
    }

    // Funzione per determinare il bonus in base ai soldi spesi
    private function getBonus($totalSpent)
    {
        if ($totalSpent >= 70) {
            return 'Hai diritto a una pizza semplice gratuita!';
        } elseif ($totalSpent >= 50) {
            return 'Hai diritto ad una bevanda gratuita!';
        } elseif ($totalSpent >= 30) {
            return 'Cliente Affezionato: continua ad ordinare per ricevere dei bonus!';
        } else {
            return 'Non hai ancora raggiunto nessun livello';
        }
    }
}