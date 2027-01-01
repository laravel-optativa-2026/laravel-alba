# Tema 05: Controladores y primer circuito MVC

| | |
|---|---|
| **Fecha de inicio** | 11/12/2026 |
| **Fecha de fin** | 11/12/2026 |
| **Tiempo dedicado** | 3 horas |
| **Rama de Git** | `tema05` |

---

## 1. 🎯 Objetivo del tema

Montar el primer circuito MVC completo: una ruta llama a un método del controlador `UserController`, el controlador pide los datos al modelo `User` y se los pasa a una vista Blade que los muestra. También crear usuarios de prueba desde el controlador y hacer una consulta con condiciones (`where`).

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Nuevos campos en la tabla `users`

Se añaden `age`, `address` y `zipCode` a la migración que trae Laravel:

```php
// database/migrations/0001_01_01_000000_create_users_table.php
$table->string('password');
$table->integer('age')->unsigned()->default(18);
$table->string('address')->nullable();
$table->bigInteger('zipCode')->unsigned()->nullable();
```

Como la migración ya estaba ejecutada, hay que deshacerlas todas y volver a lanzarlas:

```bash
docker compose exec php sh -c "cd laravel && php artisan migrate:reset"
docker compose exec php sh -c "cd laravel && php artisan migrate"
```

`migrate:reset` borra todas las tablas (también `notes` y `employees`, con sus datos de prueba) y `migrate` las vuelve a crear vacías.

### 2.2 Crear el controlador

```bash
docker compose exec php sh -c "cd laravel && php artisan make:controller UserController"
```

Se crea `app/Http/Controllers/UserController.php`. Primero se probó con un método `index()` que solo hacía `dd('Hola desde UserController@index');`, para comprobar que la ruta llegaba al controlador.

### 2.3 Rutas

```php
// routes/web.php
use App\Http\Controllers\UserController;

Route::get('/users', [UserController::class, 'index'])->name('user.index');
Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
Route::get('/users/filter', [UserController::class, 'filter'])->name('user.filter');
```

En el curso las rutas van en `/`, `/create` y `/filter`, pero `/` ya es la página de inicio de la landing de los temas anteriores, así que se han puesto bajo `/users`. Los nombres de las rutas son los mismos que en el curso.

### 2.4 Método `index()`: listar usuarios

```php
// app/Http/Controllers/UserController.php
use App\Models\User;

public function index()
{
    $usuarios = User::all();   // SELECT * FROM users

    return view('users.index', compact('usuarios'));
}
```

`compact('usuarios')` crea un array `['usuarios' => $usuarios]`, y así la vista recibe la variable `$usuarios`.

### 2.5 Vista `users/index.blade.php`

```blade
{{-- resources/views/users/index.blade.php --}}
<h1>Lista de usuarios</h1>

@if ($usuarios->isEmpty())
    <p>No hay usuarios disponibles.</p>
@else
    <ul>
        @foreach ($usuarios as $usuario)
            <li>
                {{ $loop->iteration }}. {{ $usuario->name }} ({{ $usuario->age }} años) -
                @switch(true)
                    @case($usuario->age < 18)
                        Menor de edad
                        @break
                    @case($usuario->age <= 65)
                        Adulto
                        @break
                    @default
                        Jubilado
                @endswitch
            </li>
        @endforeach
    </ul>
@endif
```

- `@if ($usuarios->isEmpty())` muestra un aviso si la tabla está vacía.
- `$loop->iteration` es el número de vuelta del `@foreach` (1, 2, 3...).
- `@switch(true)` va comprobando cada `@case` hasta encontrar el primero que se cumple; si no se cumple ninguno, entra en `@default` (más de 65: jubilado).

### 2.6 Método `create()`: usuarios de prueba

```php
use Illuminate\Support\Facades\Hash;

public function create()
{
    // Forma 1: new + save()
    $user = new User();
    $user->name = 'María García';
    $user->email = 'maria@example.com';
    $user->password = Hash::make('12345678');
    $user->age = 30;
    $user->zipCode = 28080;
    $user->save();

    // Forma 2: User::create([...])
    User::create([
        'name' => 'Juan Pérez',
        'email' => 'juan@example.com',
        'password' => Hash::make('12345678'),
        'age' => 16,
        'zipCode' => 28080,
    ]);

    // ... José Flores (70 años, CP 46001)

    return redirect()->route('user.index');
}
```

- `Hash::make()` cifra la contraseña antes de guardarla.
- `User::create()` solo guarda los campos que estén en `$fillable`, así que se añaden `age`, `address` y `zipCode` al modelo:

```php
// app/Models/User.php
protected $fillable = [
    'name', 'email', 'password', 'age', 'address', 'zipCode',
];
```

- Al terminar, `redirect()->route('user.index')` lleva al listado.
- Si los usuarios ya existen, el método no los vuelve a crear, porque el email es único y daría error.

### 2.7 Método `filter()`: consulta con condiciones

```php
public function filter()
{
    $usuarios = User::where('age', '>=', 18)
        ->where('zipCode', '=', 28080)
        ->get();

    return view('users.index', compact('usuarios'));
}
```

Dos `where` encadenados equivalen a un `AND` en SQL. Con los datos de prueba solo sale María García: Juan también es del 28080 pero es menor, y José es mayor pero de otro código postal.

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan migrate:reset` | Deshacer todas las migraciones (borra todas las tablas) |
| `php artisan migrate` | Volver a crear las tablas |
| `php artisan make:controller UserController` | Crear un controlador |
| `php artisan route:list` | Ver todas las rutas con su controlador y su nombre |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: La ruta `/` ya estaba ocupada

**Qué estaba haciendo:** Poner la ruta del listado de usuarios en `/`, como en el curso.

**Causa:** `/` es la página de inicio de la landing (`landing.index`). Si se define dos veces la misma URL, la segunda pisa a la primera.

**Solución:** Poner las rutas de usuarios bajo `/users`, manteniendo los nombres `user.index`, `user.create` y `user.filter`.

**Fuente:** [Tema 05 del curso](https://jbeteta-ies.github.io/2025_Laravel_32/content/T05/unidad05_01/)

---

## 5. ✅ Resultado final

Listado de todos los usuarios (`/users`):
![Listado de usuarios](img/tema05/usuarios.png)

Usuarios filtrados (`/users/filter`):
![Usuarios filtrados](img/tema05/filtro.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** Cómo se reparte el trabajo en MVC: la ruta decide qué método del controlador se ejecuta, el controlador pide los datos al modelo y la vista solo se encarga de mostrarlos.
- **Qué me ha costado más:** ...
- **Qué haría diferente / dudas pendientes:** ...

---
