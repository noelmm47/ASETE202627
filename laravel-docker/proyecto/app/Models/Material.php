<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
     protected $table = 'materiales';

    // La tabla no tiene created_at/updated_at, sino creado_en: lo desactivamos.
    public $timestamps = false;

    protected $fillable = [
        'tipo', 'titulo', 'autor', 'anio',
        'isbn', 'numero', 'duracion_min', 'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',   // ← la BD lo guarda como 0/1; PHP lo quiere true/false
    ];
}
