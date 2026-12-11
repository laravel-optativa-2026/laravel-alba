<?php
use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;
use App\Http\Controllers\UserController;
use App\Http\Controllers\studentsController;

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

// --- Tema 05: primer circuito MVC (usuarios) ---
// En el curso van en "/", pero ahí está la página de inicio de la landing,
// así que se agrupan bajo /users para no pisarla.

Route::get('/users', [UserController::class, 'index'])->name('user.index');
Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
Route::get('/users/filter', [UserController::class, 'filter'])->
name('user.filter');


route::prefix('students')->group(function () {
    Route::get('/students/by-id', [studentsController::class, 'getStudentById'])->name('students.by-id');
    Route::get('/students/by-lastname', [studentsController::class, 'getStudentsByLastname'])->name('students.by-lastname');
    Route::get('/students/filter-letter', [studentsController::class, 'filterStudentsByLetters'])->name('students.filter-letter');
    Route::get('/students/filter-lastname', [studentsController::class, 'filterStudentsByLastname'])->name('students.filter-lastname');
    // TODO
});

