<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';
    public $timestamps = false;      // la tabla usa fecha_prestamo, no created_at
    protected $fillable = ['material_id', 'usuario_id', 'fecha_devolucion'];
}
