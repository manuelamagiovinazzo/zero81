<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menus;
use Illuminate\Http\Request;

class MenusController extends Controller
{
    public function index()
    {
        // Carica tutte le categorie con le pizze associate
        $categories = Category::with('menus')->get();

        // Passa le categorie alla vista
        return view('menus.index', compact('categories'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        // Cerca nel nome e nella descrizione delle pizze
        $pizze = Menus::where('nome', 'LIKE', "%{$query}%")
                      ->orWhere('descrizione', 'LIKE', "%{$query}%")
                      ->get();

        return response()->json($pizze);
    }
}

