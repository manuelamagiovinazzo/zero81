<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacts'); // Si collega alla pagina contacts in cui vengono mostrati i contatti di Zero81
    }
}
