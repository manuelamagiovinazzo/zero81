<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{   
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'name', 
        'phone', 
        'details', 
        'payment_method', 
        'delivery_time', 
        'delivery_address', 
        'total'
    ];

    // Converte automaticamente il campo 'details' da JSON a array
    protected $casts = [
        'details' => 'array', // Decodifica JSON automaticamente
        'total' => 'float',  // Assicura che il totale sia sempre trattato come numero
    ];

    public $timestamps = true;
}
