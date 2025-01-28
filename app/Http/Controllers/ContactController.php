<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacts'); // Assicurati di avere una vista chiamata contacts.blade.php
    }
}
