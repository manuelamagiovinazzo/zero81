<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{   
    protected $table = 'orders';
    protected $fillable = [
        'name', 
        'phone', 
        'details', 
        'payment_method', 
        'delivery_time', 
        'delivery_address', 
        'total' // Aggiungi questo se vuoi includere anche 'address'
    ];

    // Timestamps automatici
    public $timestamps = true;
}
