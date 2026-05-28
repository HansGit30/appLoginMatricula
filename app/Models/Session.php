<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    //
    protected $table = 'sessions';

    // Como la tabla original de Laravel no tiene created_at ni updated_at, los apagamos 👇
    public $timestamps = false;

    // Indicamos que el ID es un texto aleatorio y no un número
    protected $keyType = 'string';
    public $incrementing = false;

    // Cambiamos 'device' por las columnas reales de la tabla
    protected $fillable = [
        'id',
        'user_id',
        'ip_address',
        'user_agent', // <-- Aquí es donde se guarda el dispositivo realmente
        'payload',
        'last_activity',
    ];


}
