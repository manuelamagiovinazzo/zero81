<?php

namespace App\Http\Controllers;

use App\Models\Menus;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Metodo per aggiungere al carrello
    public function addToCart($menuId)
    {
        // Trova la pizza nel menu per ID
        $menuItem = Menus::findOrFail($menuId);

        // Aggiungi la pizza al carrello nella sessione
        $cart = session()->get('cart', []);

        // Se la pizza è già nel carrello, incrementa la quantità
        if (isset($cart[$menuId])) {
            $cart[$menuId]['quantity']++;
        } else {
            $cart[$menuId] = [
                'name' => $menuItem->name,
                'price' => $menuItem->price,
                'quantity' => 1,
            ];
        }

        // Salva il carrello nella sessione
        session()->put('cart', $cart);

        // Aggiungi un messaggio di successo per ogni pizza aggiunta
        session()->flash('success', $menuItem->name . ' aggiunta al carrello');

        return redirect()->route('menus.index');
    }

    // Metodo per visualizzare il carrello
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Metodo per rimuovere una pizza dal carrello
    public function removeFromCart($menuId)
    {
        // Prendi il carrello dalla sessione
        $cart = session()->get('cart', []);

        // Se l'elemento esiste, rimuovilo
        if (isset($cart[$menuId])) {
            unset($cart[$menuId]);
            // Salva il carrello aggiornato nella sessione
            session()->put('cart', $cart);

            // Aggiungi un messaggio di successo
            session()->flash('success', 'Elemento eliminato dal carrello');
        }

        return redirect()->route('cart.index');
    }
}