<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // La tabella associata al modello
    protected $table = 'orders';

    // I campi che possono essere assegnati in massa
    protected $fillable = [
        'user_id', 
        'name', 
        'phone', 
        'details', 
        'payment_method', 
        'delivery_time', 
        'delivery_address', 
        'total'
    ];

    // I campi che devono essere trattati come tipo di dato specifico
    protected $casts = [
        'details' => 'array', // Decodifica JSON automaticamente
        'total' => 'float',  // Assicura che il totale sia sempre trattato come numero
    ];

    // Indica se il modello utilizza i timestamp
    public $timestamps = true;

    /**
     * Relazione con l'utente
     * Un ordine appartiene a un utente.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // 'user_id' è la chiave esterna
    }
}
