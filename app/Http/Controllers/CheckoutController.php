<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Mostra la pagina di checkout
    public function index()
    {
        return view('checkout.index'); // Mostra la vista di checkout
    }

    // Conferma l'ordine
    public function confirmOrder(Request $request)
    {
        // Recupera i dati inviati dal form (es. fascia oraria, nome, telefono, ecc.)
        $deliveryTime = $request->input('delivery_time');
        $name = $request->input('name');
        $phone = $request->input('phone');
        $address = $request->input('delivery_address');
        $paymentMethod = $request->input('payment_method');

        // Salva l'ordine nel database o nella sessione (puoi adattarlo come vuoi)
        // Supponiamo che il modello Order venga utilizzato
        // $order = Order::create([...]);

        // Dopo aver salvato l'ordine, reindirizziamo l'utente alla pagina di conferma
        // Passiamo la fascia oraria e gli altri dettagli tramite la sessione o il redirect
        session()->flash('order_details', [
            'delivery_time' => $deliveryTime,
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'payment_method' => $paymentMethod,
        ]);

        // Rimuoviamo gli oggetti dal carrello dopo aver confermato l'ordine
        session()->forget('cart');

        return redirect()->route('checkout.success');
    }

    // Pagina di conferma dell'ordine
    public function success()
    {
        // Recuperiamo i dettagli dell'ordine dalla sessione
        $orderDetails = session('order_details');
        return view('checkout.success', ['orderDetails' => $orderDetails]);
    }
}
