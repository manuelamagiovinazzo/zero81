<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Metodo per visualizzare gli ordini nella parte admin
    public function index()
    {
        // Recupera tutti gli ordini dal database
        $orders = Order::all(); // Puoi aggiungere una paginazione se necessario

        // Passa gli ordini alla vista 'admin.orders.index'
        return view('admin.orders.index', compact('orders'));
    }

    // Metodo per creare un nuovo ordine (ricevuto dal form di checkout)
    public function store(Request $request)
    {
        // Verifica se l'utente è autenticato
        if (auth()->check()) {
            $userId = auth()->user()->id;
        } else {
            // Gestisci il caso in cui l'utente non è autenticato
            $userId = null; // L'ID dell'utente sarà null per gli utenti non autenticati
        }

        // Validazione dei dati inviati dal form (puoi aggiungere altre regole di validazione se necessario)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|exists:users,email',  // Verifica che l'email esista nel DB
            'total' => 'required|numeric', // Calcola o ricevi il totale dal form
            'payment_method' => 'required|string',
            'delivery_address' => 'required|string|max:255',
            'delivery_time' => 'required|string',
        ]);

        // Trova l'utente con l'email fornita
        $user = User::where('email', $validated['email'])->first();

        // Crea un nuovo ordine con i dati inviati dal form
        $order = Order::create([
            'user_id' => $userId,  // Associa l'ordine all'utente (o a null per gli utenti non autenticati)
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'total' => $validated['total'],  // Il totale può essere calcolato sul lato server
            'payment_method' => $validated['payment_method'],
            'delivery_address' => $validated['delivery_address'],
            'delivery_time' => $validated['delivery_time'],
        ]);

        // Dopo che l'ordine è stato creato, possiamo redirigere l'utente alla pagina di successo
        return redirect()->route('admin.orders')->with('success', 'Ordine effettuato con successo!');
    }

    // Metodo per visualizzare i dettagli di un singolo ordine (per la parte admin)
    public function show($id)
    {
        // Trova l'ordine specifico tramite l'ID
        $order = Order::findOrFail($id);

        // Passa l'ordine alla vista per visualizzarlo
        return view('admin.orders.show', compact('order'));
    }

    // Metodo per aggiornare un ordine (ad esempio per cambiare stato, informazioni, ecc.)
    public function update(Request $request, $id)
    {
        // Trova l'ordine da aggiornare
        $order = Order::findOrFail($id);

        // Valida i dati inviati dal form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'total' => 'required|numeric',
            'payment_method' => 'required|string',
            'delivery_address' => 'required|string|max:255',
            'delivery_time' => 'required|string',
        ]);

        // Aggiorna l'ordine con i nuovi dati
        $order->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'total' => $validated['total'],
            'payment_method' => $validated['payment_method'],
            'delivery_address' => $validated['delivery_address'],
            'delivery_time' => $validated['delivery_time'],
        ]);

        // Redirigi con un messaggio di successo
        return redirect()->route('admin.orders')->with('success', 'Ordine aggiornato con successo!');
    }

    // Metodo per eliminare un ordine (opzionale)
    public function destroy($id)
    {
        // Trova l'ordine e cancella
        $order = Order::findOrFail($id);
        $order->delete();

        // Redirigi con un messaggio di successo
        return redirect()->route('admin.orders')->with('success', 'Ordine cancellato con successo!');
    }
}
