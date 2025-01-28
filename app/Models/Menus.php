<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menus extends Model
{
    use HasFactory;
    protected $table = 'menus';
    // Relazione con la tabella categories
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}


