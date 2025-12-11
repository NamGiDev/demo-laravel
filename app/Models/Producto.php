<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'nombre',
        'precio',
        'descripcion',
    ];

    /**
     * Los atributos que deben ser casteados a tipos nativos.
     * Esto es útil para 'precio', asegurando que siempre se maneje como float.
     */
    protected $casts = [
        'precio' => 'decimal:2',
    ];
}
