# Actividad 4.2: Migraciones y modelos (`employees`)

| | |
|---|---|
| **Fecha de inicio** | 11/12/2026 |
| **Fecha de fin** | 11/12/2026 |
| **Tiempo dedicado** | 2 horas |
| **Rama de Git** | `tema04` |

---

## 1. 🎯 Objetivo de la actividad

Crear la tabla `employees` con una migración, añadirle después el campo `salary` con una segunda migración, y crear el modelo `Employee` asociado a esa tabla con una clave primaria propia (`emp_id`) que no es autoincremental. Por último, comprobar con una ruta de prueba que el modelo guarda datos.

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Migración inicial de `employees`

```bash
php artisan make:migration create_employees_table
```

```php
// database/migrations/2026_12_11_000001_create_employees_table.php
public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {
        $table->integer('emp_id')->primary();
        $table->string('emp_firstname', 100);
        $table->string('emp_lastname', 100);
        $table->date('emp_birth_date');
        $table->date('emp_hire_date');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('employees');
}
```

- `integer('emp_id')->primary()` crea la clave primaria **sin autoincremento** (con `$table->id()` sí sería autoincremental).
- En Laravel las columnas son `NOT NULL` por defecto, así que no hace falta indicarlo.
- `up()` crea la tabla al hacer `migrate` y `down()` la borra al hacer `migrate:rollback`.

### 2.2 Migración para añadir `salary`

```bash
php artisan make:migration add_salary_to_employees_table
```

```php
// database/migrations/2026_12_11_000002_add_salary_to_employees_table.php
public function up(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->float('salary')->after('emp_hire_date');
    });
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->dropColumn('salary');
    });
}
```

Se usa `Schema::table` porque la tabla ya existe y solo se modifica. `float` permite guardar decimales y `after()` coloca la columna detrás de `emp_hire_date`. En MySQL la columna aparece como `double`, que es el tipo que usa Laravel para `float`.

### 2.3 Ejecutar las migraciones

```bash
docker compose exec php sh -c "cd laravel && php artisan migrate"
docker compose exec php sh -c "cd laravel && php artisan migrate:status"
```

`migrate:status` muestra las migraciones y si se han ejecutado (`Ran`).

![Estado de las migraciones](img/tema04/actividad-migrate.status.PNG)

Comprobación de que la tabla tiene todos los campos, con `salary` detrás de `emp_hire_date`:

```sql
USE laravel;
DESCRIBE employees;
```

![Estructura de la tabla employees](img/tema04/actividad-describe.PNG)

### 2.4 Modelo `Employee`

```bash
php artisan make:model Employee
```

```php
// app/Models/Employee.php
class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'emp_id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = [
        'emp_id',
        'emp_firstname',
        'emp_lastname',
        'emp_birth_date',
        'emp_hire_date',
        'salary',
    ];
}
```

| Propiedad | Para qué sirve |
|-----------|----------------|
| `$table` | Indica la tabla del modelo. Aquí Laravel ya buscaría `employees` por sí solo, pero se pone para dejarlo claro. |
| `$primaryKey` | Laravel espera que la clave primaria se llame `id`. Como se llama `emp_id`, hay que decírselo; si no, `find()` o `save()` buscarían una columna `id` que no existe. |
| `$incrementing` | En `false` le dice a Laravel que el id no lo genera la base de datos, sino que lo damos nosotras al crear el registro. |
| `$keyType` | Tipo de la clave primaria (`int`). Se usaría `string` si fuera un código de texto. |
| `$fillable` | Lista de campos que se pueden rellenar de golpe con `Employee::create([...])`. Es una protección: los campos que no están en la lista se ignoran. |

### 2.5 Ruta de prueba

```php
// routes/web.php
use App\Models\Employee;

Route::get('/crear-empleado', function () {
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
```

Como `emp_id` no es autoincremental, el id se pone a mano. La comprobación con `find(1)` evita el error de clave duplicada si se recarga la página.

![Ruta crear-empleado](img/tema04/actividad-empleado-creado.PNG)

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:migration create_employees_table` | Crear la migración de la tabla |
| `php artisan make:migration add_salary_to_employees_table` | Crear la migración que añade `salary` |
| `php artisan make:model Employee` | Crear el modelo |
| `php artisan migrate` | Ejecutar las migraciones pendientes |
| `php artisan migrate:status` | Ver qué migraciones se han ejecutado |
| `DESCRIBE employees;` | Ver la estructura de la tabla en MySQL |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: Clave primaria sin autoincremento

**Qué estaba haciendo:** Definir `emp_id` como clave primaria.

**Causa:** `$table->id()` crea siempre una columna autoincremental llamada `id`, y la actividad pide que `emp_id` no lo sea.

**Solución:** Usar `$table->integer('emp_id')->primary();` en la migración y `public $incrementing = false;` en el modelo.

**Fuente:** [Actividad 4.2 del curso](https://jbeteta-ies.github.io/2025_Laravel_32/content/T04/actividad04/)

---

## 5. ✅ Resultado final

Registro de prueba guardado en la tabla `employees`:

```sql
SELECT * FROM employees;
```

![Registro en la tabla employees](img/tema04/actividad-registro.PNG)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A crear una tabla con clave primaria propia, a modificarla con una segunda migración sin perder datos y a configurar un modelo cuando la tabla no sigue las convenciones de Laravel.
- **Qué me ha costado más:** Entender por qué hay que poner `$primaryKey` e `$incrementing`: Laravel da por hecho que la clave es `id` y autoincremental.
- **Qué haría diferente / dudas pendientes:** ...

---
