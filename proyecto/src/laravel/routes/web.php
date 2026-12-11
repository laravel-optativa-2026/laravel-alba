<?php
use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;

Route::view('/', 'landing.index')->name('index');
Route::view('/about', 'landing.about')->name('about');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');

// --- Rutas de prueba del Tema 04 (temporales, se quitarán al usar controladores) ---

Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primera nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first();
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

// --- Ruta de prueba de la Actividad 4.2 ---

Route::get('/crear-empleado', function () {
    // Como emp_id no es autoincremental, si ya existe el 1 no se puede repetir
    if (Employee::find(1)) {
        return 'El empleado 1 ya existe';
    }

    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Laura',
        'emp_lastname' => 'Martínez Pérez',
        'emp_birth_date' => '1995-04-12',
        'emp_hire_date' => '2024-09-01',
        'salary' => 1850.50,
    ]);

    return 'Empleado creado';
})->name('crear-empleado');
