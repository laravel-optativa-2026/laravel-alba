<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Lista todos los usuarios.
     */
    public function index()
    {
        // Paso 1 (prueba): dd('Hola desde UserController@index');

        // SELECT * FROM users
        $usuarios = User::all();

        return view('users.index', compact('usuarios'));
    }

    /**
     * Crea tres usuarios de prueba y vuelve al listado.
     */
    public function create()
    {
        // Si ya se crearon antes, no se repiten (el email es único)
        if (User::where('email', 'maria@example.com')->exists()) {
            return redirect()->route('user.index');
        }

        // Forma 1: new + save()
        $user = new User();
        $user->name = 'María García';
        $user->email = 'maria@example.com';
        $user->password = Hash::make('12345678');
        $user->age = 30;
        $user->address = 'Calle Mayor, 1';
        $user->zipCode = 28080;
        $user->save();

        // Forma 2: User::create([...]) (necesita $fillable en el modelo)
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => Hash::make('12345678'),
            'age' => 16,
            'address' => 'Avenida del Sol, 5',
            'zipCode' => 28080,
        ]);

        User::create([
            'name' => 'José Flores',
            'email' => 'jose@example.com',
            'password' => Hash::make('12345678'),
            'age' => 70,
            'address' => 'Plaza España, 3',
            'zipCode' => 46001,
        ]);

        return redirect()->route('user.index');
    }

    /**
     * Usuarios mayores de edad con código postal 28080.
     */
    public function filter()
    {
        $usuarios = User::where('age', '>=', 18)
            ->where('zipCode', '=', 28080)
            ->get();

        return view('users.index', compact('usuarios'));
    }

    /**
     * Usuarios que tienen al menos un recurso, con sus recursos.
     */
    public function usersWithResources()
    {
        $usuarios = User::with('recursos')
            ->has('recursos')
            ->get();

        return view('users.withResources', compact('usuarios'));
    }
}
