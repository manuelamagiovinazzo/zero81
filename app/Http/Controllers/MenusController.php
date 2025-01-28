<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menus;

class MenusController extends Controller
{
    public function index()
    {
        // Carica tutte le categorie con le pizze associate
        $categories = Category::with('menus')->get();

        // Passa le categorie alla vista
        return view('menus.index', compact('categories'));
    }
}

