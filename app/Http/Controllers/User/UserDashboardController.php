<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class UserDashboardController extends Controller
{   
    
    public function showOrderHistory()
    {
        // Recupera gli ordini dell'utente autenticato
        $orders = auth()->user()->orders; // Assumendo che l'utente abbia una relazione 'orders' con il modello Order
    
        return view('order_history', compact('orders'));
    }
    

    public function index()
    {
        // Recupera l'utente loggato
        $user = auth()->user();
        
        // Recupera gli ordini dell'utente loggato
        $orders = Order::where('user_id', $user->id)->get(); 

        // Passa l'utente e gli ordini alla vista
        return view('dashboard.user_dashboard', compact('orders', 'user'));
    }
}
