<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Metodo per mostrare la dashboard degli admin
    public function index()
    {
        return view('admin.dashboard');
    }
}
