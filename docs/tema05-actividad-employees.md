# Actividad 5.3: Controladores y rutas con la tabla `employees`

| | |
|---|---|
| **Fecha de inicio** | 01/01/2027 |
| **Fecha de fin** | 01/01/2027 |
| **Tiempo dedicado** | ... |
| **Rama de Git** | `tema05` |

---

## 1. 🎯 Objetivo de la actividad

Mostrar los empleados de la tabla `employees` (creada en la actividad 4.2) de cuatro formas distintas: dos listados ordenados y dos filtrados. Cada uno tiene su ruta y su método en el controlador, pero todos usan la misma vista.

---

## 2. 🛠️ Desarrollo paso a paso

### Paso previo: Importar los datos de prueba

El fichero `employees.sql` del curso trae 100 empleados ficticios. Se guarda en `proyecto/docker/scripts/`, que el contenedor de MySQL ve como `/scripts`, y se importa (pide la contraseña del usuario `alumno`):

```bash
docker compose exec mysql sh -c "mysql -ualumno -p --default-character-set=utf8mb4 laravel < /scripts/employees.sql"
```

`--default-character-set=utf8mb4` hace que las tildes se guarden bien.

Total de filas y vista parcial de la tabla:

![Datos cargados](img/tema05/5-3-datos-cargados.png)

### Paso 1: Crear el controlador `EmployeeController`

```bash
docker compose exec php sh -c "cd laravel && php artisan make:controller EmployeeController"
```

![Crear el controlador](img/tema05/5-3-paso1-make-controller.png)

```php
// app/Http/Controllers/EmployeeController.php
public function byId()
{
    $employees = Employee::orderBy('emp_id')->get();

    return view('employees.index', compact('employees'));
}

public function byLastName()
{
    $employees = Employee::orderBy('emp_lastname')
        ->orderBy('emp_firstname')
        ->get();

    return view('employees.index', compact('employees'));
}

public function lastNameStartsWith()
{
    $employees = Employee::where('emp_lastname', 'like', 'A%')
        ->orderBy('emp_lastname')
        ->orderBy('emp_firstname')
        ->get();

    return view('employees.index', compact('employees'));
}

public function bornIn()
{
    $employees = Employee::whereYear('emp_birth_date', 1990)
        ->orderBy('emp_lastname')
        ->orderBy('emp_firstname')
        ->get();

    return view('employees.index', compact('employees'));
}
```

- `orderBy()` ordena de menor a mayor. Con dos seguidos, el segundo solo decide cuando hay empate en el primero.
- `where('emp_lastname', 'like', 'A%')` busca los apellidos que empiezan por A. MySQL no distingue tildes al comparar, así que también salen los `Álvarez`.
- `whereYear('emp_birth_date', 1990)` compara solo el año de la fecha.

### Paso 2: Definir las rutas

```php
// routes/web.php
use App\Http\Controllers\EmployeeController;

Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.born');
```

Listado de rutas:

| URI | Nombre |
|-----|--------|
| `/employees/by-id` | `employees.byId` |
| `/employees/by-lastname` | `employees.byLastName` |
| `/employees/filter-letter` | `employees.starts` |
| `/employees/filter-year` | `employees.born` |

![Rutas registradas](img/tema05/5-3-paso2-rutas.png)

### Paso 3: Crear la vista `employees/index.blade.php`

Primero se añaden los `casts` al modelo, para que Laravel convierta las fechas en objetos Carbon:

```php
// app/Models/Employee.php
protected $casts = [
    'emp_birth_date' => 'date',
    'emp_hire_date' => 'date',
];
```

Parte principal de la vista (el resto es la cabecera HTML, un estilo sencillo para la tabla y los enlaces a los cuatro listados):

```blade
{{-- resources/views/employees/index.blade.php --}}
@if ($employees->isEmpty())
    <p>No hay empleados que cumplan el criterio.</p>
@else
    <table>
        <caption>Total de registros: {{ $employees->count() }}</caption>
        <thead>
            <tr>
                <th>ID</th>
                <th>Apellidos</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Fecha de contratación</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <td>{{ $employee->emp_id }}</td>
                    <td>{{ $employee->emp_lastname }}</td>
                    <td>{{ $employee->emp_firstname }}</td>
                    <td>{{ $employee->emp_birth_date->age }}</td>
                    <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
```

**Cómo se calculan la edad y la fecha:**

- **Edad:** `$employee->emp_birth_date->age`. Carbon compara la fecha de nacimiento con la de hoy y devuelve los años cumplidos como número entero.
- **Fecha de contratación:** `$employee->emp_hire_date->format('Y-m-d')`, que la muestra como `YYYY-MM-DD`.

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `mysql ... laravel < /scripts/employees.sql` | Importar los datos de prueba |
| `php artisan make:controller EmployeeController` | Crear el controlador |
| `php artisan route:list --name=employees` | Ver solo las rutas de empleados |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: El enunciado da dos años distintos

**Qué estaba haciendo:** Programar el filtro por año de nacimiento (`bornIn`).

**Causa:** La descripción del método dice 1980, pero la tabla de rutas, las comprobaciones y la rúbrica dicen 1990.

**Solución:** Usar 1990, que es el año que se comprueba y se evalúa.

**Fuente:** [Actividad 5.3 del curso](https://jbeteta-ies.github.io/2025_Laravel_32/content/T05/actividad05/)

---

## 5. ✅ Resultado final

`/employees/by-id`: los 100 empleados por ID.

![Listado por ID](img/tema05/5-3-by-id.png)

`/employees/by-lastname`: los 100 empleados por apellidos y nombre.

![Listado por apellidos](img/tema05/5-3-by-lastname.png)

`/employees/filter-letter`: los 7 empleados con apellido que empieza por A.

![Apellidos que empiezan por A](img/tema05/5-3-filter-letter.png)

`/employees/filter-year`: los 6 empleados nacidos en 1990.

![Nacidos en 1990](img/tema05/5-3-filter-year.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A ordenar y filtrar con Eloquent, y a usar una sola vista para varios métodos del controlador, porque todos le pasan la misma variable `$employees`.
- **Qué me ha costado más:** ...
- **Qué haría diferente / dudas pendientes:** ...

---
