<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';          // ← tu tabla, no 'users'

    public $timestamps = false;             // tu tabla usa creado_en, no created_at/updated_at

    protected $fillable = ['email', 'password_hash', 'rol'];

    /**
     * Laravel guarda la contraseña en la columna 'password'.
     * La tuya se llama 'password_hash'. Con esta línea, le dices dónde está.
     */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    /**
     * Y esta es la otra mitad: cuando Laravel rehashea la contraseña
     * (porque su coste bcrypt es 12 y el tuyo era 10), llama a este método.
     * Sin sobrescribirlo, intentaría escribir en una columna 'password'
     * que no existe → error de SQL al iniciar sesión.
     */
    public function setAuthPassword($password): void
    {
        $this->password_hash = $password;
    }
}
