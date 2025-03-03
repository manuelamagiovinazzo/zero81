<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderAdminController extends Controller
{
    // Mostra tutti gli ordini nel pannello Admin con possibilità di ricerca.
    public function index(Request $request)
    {
        $query = Order::query();

        // Se è presente un termine di ricerca, filtra gli ordini
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('id', 'like', "%$search%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%$search%");
                  });
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return view('admin.orders.index', compact('orders'));
    }

    // Mostra i dettagli di un singolo ordine.
    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // Elimina un ordine (se necessario)

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Ordine eliminato con successo!');
    }

    // Fetch today's orders
    public function getTodayOrders()
    {
        $today = now()->startOfDay();
        $orders = Order::where('created_at', '>=', $today)
                       ->where('status', '!=', 'completed')
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('admin.orders.in_progress', compact('orders'));
    }

    // Mark an order as completed
    public function completeOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'completed';
        $order->save();

        return redirect()->route('admin.orders.in_progress')->with('success', 'Ordine completato con successo!');
    }
}
