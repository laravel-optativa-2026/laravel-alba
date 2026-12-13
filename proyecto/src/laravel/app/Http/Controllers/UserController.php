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
}
class studentsController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }
    public function getStudentById(Request $request)
    {
        $studentId = $request->input('stu_id');
        $student = Student::find($studentId);

        if ($student) {
            return view('students.show', compact('student'));
        } else {
            return redirect()->route('students.index')->with('error', 'Estudiante no encontrado.');
        }
    }
    public function getStudentsByLastname(Request $request)
    {
        $lastname = $request->input('stu_lastname');
        $students = Student::where('stu_lastname', 'like', '%' . $lastname . '%')->get();

        return view('students.index', compact('students'));
    }
    public function startsWith(Request $request)
    {
        $letter = $request->input('letter');
        $students = Student::where('stu_firstname', 'like', '%M%')->get();
        orderBy('stu_firstname', 'asc')->get();

        return view('students.index', compact('students'));
    }
    public function inLastNames(Request $request)
    {
        $letter = $request->input('letter');
        $students = Student::where('stu_lastname', 'like', '%Gil%' || '%Molina%' || '%Ortega%' )->get();
        orderBy('stu_lastname', 'asc')->get();
        $students = Student::whereIn('stu_lastname', ['Gil', 'Molina', 'Ortega'])->get();

        return view('students.index', compact('students'));
    }
}
