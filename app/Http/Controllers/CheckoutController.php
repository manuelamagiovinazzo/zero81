<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class CheckoutController extends Controller
{
    // Mostra la pagina di checkout
    public function index()
    {
        $user = auth()->user();
        $userData = null;

        if ($user) {
            $userData = [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'delivery_address' => $user->delivery_address
            ];
        }

        return view('checkout.index', ['userData' => $userData]);
    }

    // Conferma l'ordine e lo salva nel database
    public function confirmOrder(Request $request)
    {
        // Validazione dei dati
        $request->validate([
            'delivery_time' => 'required|string',
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                'regex:/^3\d{9}$/', // Verifica che il numero inizi con "3" e abbia 10 cifre
            ],
            'delivery_address' => 'required|string|max:255',
            'payment_method' => 'required|string|in:contanti,pos',
            'email' => [
                'required',
                'regex:/^[^@]+@[^@]+\.[^@]+$/', // Verifica che l'email rispetti il formato base []@[].[]
            ],
        ],
            [
                // Messaggi di errore personalizzati
                'delivery_time.required' => 'Il campo "Fascia oraria" è obbligatorio.',
                'name.required' => 'Il nome è obbligatorio.',
                'name.max' => 'Il nome non può superare i 255 caratteri.',
                'phone.required' => 'Il numero di telefono è obbligatorio.',
                'phone.regex' => 'Il numero di telefono deve avere 10 cifre e iniziare con "3".',
                'delivery_address.required' => 'L\'indirizzo di consegna è obbligatorio.',
                'delivery_address.max' => 'L\'indirizzo di consegna non può superare i 255 caratteri.',
                'payment_method.required' => 'Il metodo di pagamento è obbligatorio.',
                'payment_method.in' => 'Il metodo di pagamento deve essere "contanti" o "pos".',
                'email.required' => 'L\'email è obbligatoria.',
                'email.regex' => 'Inserisci un\'email valida nel formato [testo]@[dominio].[suffisso].',
            ]
        );

        // Recupera il carrello dalla sessione
        $cart = session('cart', []);

        // Calcola il totale dell'ordine    
        $delivery_fee = 2.00; // Costo fisso della consegna
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']) + $delivery_fee;

        // Recupera l'ID dell'utente autenticato
        $userId = auth()->check() ? auth()->id() : null; // Imposta $userId su null se l'utente non è autenticato

        // Salva l'ordine nel database
        $order = Order::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'delivery_address' => $request->delivery_address,
            'delivery_time' => $request->delivery_time,
            'payment_method' => $request->payment_method,
            'details' => json_encode(array_values($cart), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'total' => $total,
            'user_id' => $userId, // Usa l'ID dell'utente autenticato
        ]);

        // Salva i dettagli nella sessione per la pagina di conferma
        session()->put('order_details', $order->toArray());

        // Svuota il carrello dopo aver confermato l'ordine
        session()->forget('cart');

        // Reindirizza alla pagina di conferma
        return redirect()->route('checkout.success');
    }

    // Aggiorna le informazioni dell'utente
    public function updateUserInfo(Request $request)
    {
        $request->validate([
            'field' => 'required|in:phone,delivery_address',
            'value' => 'required|string'
        ]);

        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        $field = $request->input('field');
        $value = $request->input('value');

        $user->$field = $value;
        $user->save();

        return response()->json(['success' => true, 'message' => 'Campo aggiornato con successo']);
    }

    // Pagina di conferma dell'ordine
    public function success()
    {
        // Recuperiamo i dettagli dell'ordine dalla sessione
        $orderDetails = session('order_details');

        // Se la sessione è vuota, evita errori
        if (!$orderDetails) {
            return redirect()->route('checkout.index')->with('error', 'Nessun ordine trovato.');
        }

        return view('checkout.success', compact('orderDetails'));
    }
}
