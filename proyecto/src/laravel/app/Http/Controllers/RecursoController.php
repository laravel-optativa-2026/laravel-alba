<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use App\Models\User;

class RecursoController extends Controller
{
    /**
     * Lista todos los recursos con su usuario.
     */
    public function index()
    {
        $recursos = Recurso::with('user')->get();

        return view('recursos.index', compact('recursos'));
    }

    /**
     * Crea un recurso de ejemplo asociado al usuario indicado.
     */
    public function createForUser($id)
    {
        $user = User::findOrFail($id);

        Recurso::create([
            'user_id' => $user->id,
            'titulo' => 'Recurso de ejemplo',
            'descripcion' => 'Texto demostrativo para el alumno',
        ]);

        return redirect()->route('recursos.index');
    }
}
