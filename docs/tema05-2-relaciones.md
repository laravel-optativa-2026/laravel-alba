# Tema 5.2: Relaciones uno a muchos (usuarios y recursos)

| | |
|---|---|
| **Fecha de inicio** | 01/01/2027 |
| **Fecha de fin** | 01/01/2027 |
| **Tiempo dedicado** | 3h |
| **Rama de Git** | `tema05` |

---

## 1. 🎯 Objetivo del tema

Relacionar dos tablas: un usuario puede tener muchos recursos y cada recurso pertenece a un solo usuario. Se crea la tabla `recursos` con una clave foránea a `users`, se define la relación en los dos modelos y se muestra desde los dos lados: los recursos con su usuario y los usuarios con sus recursos.

---

## 2. 🛠️ Desarrollo paso a paso

### Paso 1: Crear el modelo y la migración de `recursos`

Con `-m` se crean el modelo y la migración a la vez:

```bash
docker compose exec php sh -c "cd laravel && php artisan make:model Recurso -m"
```

![Crear modelo y migración](img/tema05/5-2-paso1-make-model.png)

Se completa la migración con las columnas:

```php
// database/migrations/2027_01_01_150449_create_recursos_table.php
Schema::create('recursos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('titulo');
    $table->text('descripcion')->nullable();
    $table->timestamps();
});
```

- `foreignId('user_id')` crea la columna de la clave foránea.
- `constrained()` la enlaza con `users.id`; Laravel lo deduce del nombre `user_id`.
- `onDelete('cascade')` borra los recursos de un usuario cuando se borra ese usuario.

Se ejecuta la migración. Solo se lanza la nueva, así que los usuarios que ya había no se pierden:

```bash
docker compose exec php sh -c "cd laravel && php artisan migrate"
```

![Ejecutar la migración](img/tema05/5-2-paso1-migrate.png)

Estructura de la tabla en MySQL. `MUL` en `user_id` indica que la columna tiene un índice, el de la clave foránea:

![Estructura de la tabla recursos](img/tema05/5-2-paso1-describe.png)

### Paso 2: Modelo `Recurso` (tabla hija)

```php
// app/Models/Recurso.php
class Recurso extends Model
{
    protected $fillable = ['user_id', 'titulo', 'descripcion'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

`belongsTo` indica que cada recurso tiene un solo usuario dueño.

### Paso 3: Modelo `User` (tabla padre)

Se añade la relación inversa:

```php
// app/Models/User.php
public function recursos()
{
    return $this->hasMany(Recurso::class);
}
```

`hasMany` indica que un usuario puede tener cero, uno o muchos recursos.

### Paso 4: Controlador `RecursoController`

```bash
docker compose exec php sh -c "cd laravel && php artisan make:controller RecursoController"
```

![Crear el controlador](img/tema05/5-2-paso4-make-controller.png)

```php
// app/Http/Controllers/RecursoController.php
use App\Models\Recurso;
use App\Models\User;

public function index()
{
    $recursos = Recurso::with('user')->get();

    return view('recursos.index', compact('recursos'));
}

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
```

- `with('user')` trae los usuarios junto con los recursos en solo dos consultas, en vez de hacer una consulta más por cada recurso.
- `findOrFail($id)` busca el usuario y, si no existe, devuelve un error 404.

### Paso 5: Rutas

```php
// routes/web.php
use App\Http\Controllers\RecursoController;

Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [RecursoController::class, 'createForUser'])->name('recursos.createForUser');
```

Comprobación con `route:list` (incluye también la ruta del paso 7):

![Rutas registradas](img/tema05/5-2-paso5-rutas.png)

### Paso 6: Vista del listado de recursos

```blade
{{-- resources/views/recursos/index.blade.php --}}
<h1>Listado de Recursos</h1>
<ul>
@foreach ($recursos as $recurso)
    <li>
        <strong>{{ $recurso->titulo }}</strong><br>
        Usuario: {{ $recurso->user->name }}<br>
        Descripción: {{ $recurso->descripcion }}
    </li>
@endforeach
</ul>
```

`$recurso->user` accede al usuario a través de la relación, sin escribir ningún `JOIN`.

Para probarlo se entra dos veces en `/recursos/create/1` (María) y una en `/recursos/create/2` (Juan). Cada visita crea un recurso y redirige a `/recursos`:

![Listado de recursos](img/tema05/5-2-paso6-recursos.png)

Los mismos registros en la base de datos, cada uno con su `user_id`:

![Registros de la tabla recursos](img/tema05/5-2-paso6-select.png)

### Paso 7: Listar usuarios con sus recursos

Ahora la relación desde el otro lado. Método nuevo en `UserController`:

```php
// app/Http/Controllers/UserController.php
public function usersWithResources()
{
    $usuarios = User::with('recursos')
        ->has('recursos')
        ->get();

    return view('users.withResources', compact('usuarios'));
}
```

- `with('recursos')` carga los recursos de todos los usuarios de una vez.
- `has('recursos')` deja solo los usuarios que tienen al menos un recurso.

Ruta:

```php
// routes/web.php
Route::get('/usersWithResources', [UserController::class, 'usersWithResources'])->name('users.withResources');
```

Vista, con un listado dentro de otro:

```blade
{{-- resources/views/users/withResources.blade.php --}}
<h1>Usuarios con recursos</h1>
<ul>
@foreach ($usuarios as $usuario)
    <li>
        <strong>{{ $usuario->name }}</strong> ({{ $usuario->email }})
        <ul>
            @foreach ($usuario->recursos as $recurso)
                <li>
                    {{ $recurso->titulo }}
                    @if($recurso->descripcion)
                        – {{ $recurso->descripcion }}
                    @endif
                </li>
            @endforeach
        </ul>
    </li>
@endforeach
</ul>
```

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:model Recurso -m` | Crear el modelo y su migración a la vez |
| `php artisan migrate` | Ejecutar las migraciones pendientes |
| `php artisan migrate:status` | Ver qué migraciones se han ejecutado |
| `php artisan make:controller RecursoController` | Crear el controlador |
| `php artisan route:list --name=recursos` | Ver solo las rutas cuyo nombre contiene `recursos` |

---

## 4. 🐞 Problemas encontrados y soluciones

### Aspecto a tener en cuenta: cada visita crea un recurso nuevo

**Qué pasa:** `/recursos/create/{id}` es una ruta `GET` que guarda datos, así que cada vez que se entra en ella se crea otro recurso igual. Por eso María aparece con dos.

**Por qué no es un error:** es solo una ruta de prueba, como en el curso. En una aplicación real se crearía con un formulario y una ruta `POST`.

**Fuente:** [Unidad 5.2 del curso](https://jbeteta-ies.github.io/2025_Laravel_32/content/T05/unidad05_02/)

---

## 5. ✅ Resultado final

Usuarios con sus recursos (`/usersWithResources`). José Flores no sale porque no tiene ninguno:

![Usuarios con recursos](img/tema05/5-2-paso7-users-with-resources.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** La clave foránea va en la tabla hija (`recursos`). El modelo padre usa `hasMany()` y el hijo `belongsTo()`, y con eso se accede a los datos relacionados como si fueran una propiedad.
- **Qué me ha costado más:** ...
- **Qué haría diferente / dudas pendientes:** ...

---
