# Tema 04: Migraciones y modelos

| | |
|---|---|
| **Fecha de inicio** | 10/12/2026 |
| **Fecha de fin** | 11/12/2026 |
| **Tiempo dedicado** | 4 horas |
| **Rama de Git** | `tema04` |

---

## 1. 🎯 Objetivo del tema

Conectar Laravel con la base de datos MySQL del contenedor, crear la tabla `notes` con migraciones (y modificarla después con otra migración) y crear el modelo `Note` para guardar y borrar notas desde PHP con Eloquent, sin escribir SQL.

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Conexión a la base de datos

Por defecto Laravel usa SQLite. Se cambia el `.env` para que use el MySQL de Docker. El host es `mysql` porque es el nombre del servicio en `docker-compose.yml`.

```
# proyecto/src/laravel/.env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=alumno
DB_PASSWORD=alumno
```

En `.env.example` se pone lo mismo pero con `DB_PASSWORD` vacío, porque ese archivo sí se sube a GitHub.

### 2.2 Creación de la base de datos

Se crea la base de datos `laravel` entrando como root y se le dan permisos al usuario `alumno`:

```bash
docker compose exec mysql mysql -uroot -p
```

```sql
CREATE DATABASE `laravel` DEFAULT CHARACTER SET = 'utf8mb4';
GRANT ALL PRIVILEGES ON laravel.* TO 'alumno'@'%';
FLUSH PRIVILEGES;
SHOW DATABASES;
```

### 2.3 Migraciones por defecto

Desde el contenedor de PHP se ejecutan las migraciones que trae Laravel (usuarios, caché, trabajos, sesiones...):

```bash
docker compose exec -w /var/www/html/laravel php bash
php artisan migrate
```

Si se ejecuta otra vez, sale `Nothing to migrate`, porque Laravel apunta en la tabla `migrations` las que ya ha hecho.

### 2.4 Migración de la tabla `notes`

```bash
php artisan make:migration create_notes_table
```

```php
// database/migrations/2026_12_10_000001_create_notes_table.php
public function up(): void
{
    Schema::create('notes', function (Blueprint $table) {
        $table->id();
        $table->string('title', 255);
        $table->text('description');
        $table->boolean('done')->default(false);
        $table->date('deadline')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('notes');
}
```

`up()` crea la tabla y `down()` la deshace. Con `php artisan migrate:rollback` se ejecuta `down()` y la tabla desaparece; con `php artisan migrate` vuelve a crearse.

El campo `deadline` se añadió editando esta migración (rollback, añadir la línea y migrate otra vez). Esto solo vale mientras se está desarrollando, porque el rollback borra los datos de la tabla.

### 2.5 Migración para modificar la tabla

La forma correcta de cambiar una tabla que ya tiene datos es crear otra migración:

```bash
php artisan make:migration update_notes_table
```

```php
// database/migrations/2026_12_10_000002_update_notes_table.php
public function up(): void
{
    Schema::table('notes', function (Blueprint $table) {
        $table->string('author')->after('description')->nullable();
    });
}

public function down(): void
{
    Schema::table('notes', function (Blueprint $table) {
        $table->dropColumn('author');
    });
}
```

Se usa `Schema::table` (modificar) en vez de `Schema::create` (crear). Así se añade la columna `author` detrás de `description` sin perder las notas guardadas.

### 2.6 Modelo `Note`

```bash
php artisan make:model Note
```

```php
// app/Models/Note.php
class Note extends Model
{
    protected $fillable = ['title', 'description', 'done', 'deadline', 'author'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'done' => 'boolean',
        'deadline' => 'date',
    ];
}
```

- No hace falta `$table` porque el modelo `Note` busca automáticamente la tabla `notes`.
- `$fillable`: campos que se pueden rellenar de golpe con `Note::create([...])`.
- `$hidden`: campos que no salen al convertir la nota a JSON.
- `$casts`: convierte `done` a `true`/`false` y `deadline` a fecha.

### 2.7 Rutas de prueba para crear y eliminar notas

Rutas temporales en `routes/web.php` para comprobar que el modelo funciona:

```php
use App\Models\Note;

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
```

Al entrar en `localhost:8080/crear-nota` se guarda una fila en `notes`, y con `localhost:8080/eliminar-nota` se borra la primera.

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `docker compose exec mysql mysql -uroot -p` | Entrar en MySQL como root dentro del contenedor |
| `docker compose exec -w /var/www/html/laravel php bash` | Entrar en el contenedor de PHP, en la carpeta de Laravel |
| `php artisan migrate` | Ejecutar las migraciones pendientes (crear/modificar tablas) |
| `php artisan migrate:rollback` | Deshacer el último lote de migraciones |
| `php artisan make:migration nombre` | Crear un archivo de migración nuevo |
| `php artisan make:model Note` | Crear un modelo (`-m` crea también su migración) |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: Permisos del usuario `alumno`

**Qué estaba haciendo:** Crear la base de datos `laravel` con el usuario `alumno`.

**Error:**

```
Access denied for user 'alumno'@'%' to database 'laravel'
```

**Causa:** Docker solo le da permisos a `alumno` sobre la base de datos `test`. El script `01-grants.sql` usa `GRANT ... IDENTIFIED BY`, que es la sintaxis antigua y en MySQL 8 da error, así que esos permisos no se aplicaron.

**Solución:** Crear la base de datos como root y dar los permisos con la sintaxis de MySQL 8 (sin `IDENTIFIED BY`):

```sql
GRANT ALL PRIVILEGES ON laravel.* TO 'alumno'@'%';
FLUSH PRIVILEGES;
```

**Fuente:** [Tema 04 del curso](https://jbeteta-ies.github.io/2025_Laravel_32/content/T04/unidad04_01/)

### Problema 2: `$fillable` y `$guarded` a la vez

**Causa:** Los apuntes ponen las dos propiedades en el modelo, pero hacen lo contrario: `$fillable` dice qué campos se pueden rellenar y `$guarded` cuáles no. Laravel usa una u otra.

**Solución:** Dejar solo `$fillable`, que es más claro.

---

## 5. ✅ Resultado final

Migraciones ejecutadas (`php artisan migrate:status`): las de `notes` salen con `Ran`.
![Estado de las migraciones](img/tema04/actividad-migrate.status.PNG)

Ruta `/crear-nota`: se guarda una nota en la tabla `notes`.
![Nota creada](img/tema04/notacreada.PNG)

Ruta `/eliminar-nota`: se borra la primera nota de la tabla.
![Nota eliminada](img/tema04/eliminar.PNG)

La web del tema anterior sigue funcionando ahora que Laravel usa MySQL.
![Página de servicios](<img/tema04/servicios ej4.PNG>)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A conectar Laravel con MySQL desde el `.env`, a crear y modificar tablas con migraciones en vez de con SQL, y a usar un modelo de Eloquent para guardar y borrar datos.
- **Qué me ha costado más:** Entender la diferencia entre editar una migración antigua (rollback, solo en desarrollo) y crear una migración nueva para modificar una tabla con datos.
- **Qué haría diferente / dudas pendientes:** Me queda pendiente ver cómo usar el modelo desde un controlador en vez de con rutas de prueba.

---
