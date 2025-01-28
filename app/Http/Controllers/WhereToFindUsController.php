<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhereToFindUsController extends Controller
{
    public function index()
    {
        return view('where_to_find_us'); // Assicurati di avere una vista chiamata where_to_find_us.blade.php
    }
}
