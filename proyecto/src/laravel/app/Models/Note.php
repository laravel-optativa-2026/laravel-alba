<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    // La tabla se llama "notes", así que no hace falta $table.

    // Campos que se pueden rellenar de golpe (Note::create([...]))
    protected $fillable = ['title', 'description', 'done', 'deadline', 'author'];

    // Campos que no se muestran al convertir la nota a JSON
    protected $hidden = ['created_at', 'updated_at'];

    // Convierte los valores al tipo correcto al leerlos
    protected $casts = [
        'done' => 'boolean',
        'deadline' => 'date',
    ];
}
