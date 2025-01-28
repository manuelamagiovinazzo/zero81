<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminController extends Controller
{
    public function orders() {
        $orders = Order::all();
        return view('admin.orders', ['orders' => $orders]);
    }
}
