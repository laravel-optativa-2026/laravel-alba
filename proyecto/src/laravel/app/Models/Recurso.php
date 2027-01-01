<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recurso extends Model
{
    protected $fillable = ['user_id', 'titulo', 'descripcion'];

    // Un recurso pertenece a un solo usuario (tabla hija)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
