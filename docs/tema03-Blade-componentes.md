# Tema 03: Vistas con Blade (layouts, parciales y componentes)

| | |
|---|---|
| **Fecha de inicio** | dd/mm/aaaa |
| **Fecha de fin** | 10/12/2026 |
| **Tiempo dedicado** | X horas |
| **Rama de Git** | `tema03` |

---

## 1. 🎯 Objetivo del tema

Organizar las vistas de la web para no repetir código: un layout común que heredan todas las páginas, el menú en una vista parcial y un componente `card` reutilizable para mostrar los servicios. También mover el CSS y las imágenes a `public/` para que el navegador pueda cargarlos.

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Estructura de carpetas

Las vistas quedan organizadas así (rutas relativas a `proyecto/src/laravel`):

```
resources/views/
├── _partials/nav.blade.php
├── components/card.blade.php
└── landing/
    ├── layouts/landing.blade.php
    ├── index.blade.php
    ├── about.blade.php
    ├── services.blade.php
    └── contact.blade.php
public/assets/
├── css/style.css
└── images/servicios.png
```

### 2.2 Layout principal

El layout es la plantilla común con el `<head>`, el menú, el contenido y el pie. Cada página solo rellena los huecos marcados con `@yield`.

```blade
{{-- resources/views/landing/layouts/landing.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Pie de página &copy; 2025</p>
    </footer>
</body>
</html>
```

### 2.3 Menú como vista parcial

El menú se repite en todas las páginas, así que se saca a un archivo aparte y se incluye en el layout con `@include('_partials.nav')`. Los enlaces usan `route()` con el nombre de la ruta.

```blade
{{-- resources/views/_partials/nav.blade.php --}}
<nav>
    <ul>
        <li><a href="{{ route('index') }}">Inicio</a></li>
        <li><a href="{{ route('about') }}">Sobre nosotros</a></li>
        <li><a href="{{ route('services') }}">Servicios</a></li>
        <li><a href="{{ route('contact') }}">Contacto</a></li>
    </ul>
</nav>
```

### 2.4 Componente `card`

Los archivos de `resources/views/components/` se pueden usar como etiquetas `<x-nombre>`. Con `@props` se declara el atributo `title`, y lo que va entre las etiquetas aparece en `{{ $slot }}`.

```blade
{{-- resources/views/components/card.blade.php --}}
@props(['title' => null])
<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128">
    <div>{{ $slot }}</div>
</div>
```

### 2.5 Vista de servicios usando el componente

```blade
{{-- resources/views/landing/services.blade.php --}}
@extends('landing.layouts.landing')
@section('title', 'Servicios')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
    <x-card title="Servicio 1">
        <p>Descripción breve del servicio 1.</p>
    </x-card>

    <x-card title="Servicio 2">
        <p>Descripción breve del servicio 2.</p>
    </x-card>

    <x-card title="Servicio 3">
        <p>Descripción breve del servicio 3.</p>
    </x-card>
@endsection
```

### 2.6 CSS e imágenes en `public/`

La función `asset()` genera una URL hacia la carpeta `public/`, así que el CSS se mueve a `public/assets/css/style.css` y la imagen a `public/assets/images/servicios.png`. El CSS pone el menú en horizontal y las tarjetas en fila:

```css
/* public/assets/css/style.css */
.card {
    border: 1px solid #ccc;
    padding: 15px;
    margin: 10px;
    display: inline-block;
    width: 200px;
}

nav ul {
    display: flex;
    gap: 20px;
    list-style: none;
}
```

### 2.7 Definición de rutas

```php
// routes/web.php
<?php
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.index')->name('index');
Route::view('/about', 'landing.about')->name('about');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');
```

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `docker compose exec -w /var/www/html/laravel php php artisan view:clear` | Borra la caché de vistas compiladas de Blade para que se vean los cambios |
| `php artisan route:list` | Muestra todas las rutas con su nombre, útil para comprobar que `route('...')` existe |
| `docker compose up -d` | Levanta los contenedores del proyecto (nginx, PHP y MySQL) |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: No encontraba el layout

**Qué estaba haciendo:** Abrir cualquier página después de crear las vistas con `@extends`.

**Error:**

```
View [landing.layouts.landing] not found.
```

**Causa:** En `@extends`, Blade cambia cada punto por una carpeta, así que buscaba `resources/views/landing/layouts/landing.blade.php`. El layout estaba en `resources/views/landing/landing.blade.php`, un nivel más arriba.

**Solución:** Mover el layout a la carpeta `landing/layouts/` y limpiar la caché de vistas.

```bash
docker compose exec -w /var/www/html/laravel php php artisan view:clear
```

**Fuente:** [Tema 03 del curso](https://jbeteta-ies.github.io/2025_Laravel_32/content/T03/unidad03_01/)

### Problema 2: La ruta `/` mostraba la página de bienvenida de Laravel

**Causa:** En `web.php` había dos rutas `/`: la original que devolvía `welcome` y la nueva que devolvía `landing.index`.

**Solución:** Borrar la ruta antigua de `welcome` y dejar solo `Route::view('/', 'landing.index')->name('index');`.

### Problema 3: Archivos duplicados y mezclados

**Causa:** `services.blade.php` tenía dos versiones seguidas (una con `@component` y otra con `<x-card>`) y `card.blade.php` tenía tres versiones mezcladas. Además, había un menú antiguo que usaba `route('home')`, una ruta que no existe.

**Solución:** Dejar solo la versión con `<x-card>`, crear el componente limpio en `components/card.blade.php` y borrar `landing/card.blade.php`, `landing/nav.blade.php` y `landing/home.blade.php`.

### Problema 4: No se cargaban los estilos

**Causa:** El CSS estaba en `resources/views/landing/style.css`. El navegador solo puede descargar archivos que estén dentro de `public/`.

**Solución:** Mover el archivo a `public/assets/css/style.css` y enlazarlo en el `<head>` con `asset('assets/css/style.css')`.

---

## 5. ✅ Resultado final

Todas las páginas heredan el mismo layout: menú horizontal arriba, título propio y pie de página.

Vista *index.blade.php* (`/`)
![Página de inicio](img/TEMA03/BIENVENIDO.PNG)

Vista *about.blade.php* (`/about`)
![Página sobre nosotros](img/TEMA03/ABOUT.PNG)

Vista *services.blade.php* (`/services`): tres componentes `<x-card>` en fila, con borde, título, imagen y descripción.
![Página de servicios con las tres tarjetas](img/TEMA03/SERVICIOS.PNG)

Vista *contact.blade.php* (`/contact`)
![Página de contacto](img/TEMA03/CONTACTO.PNG)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A usar un layout con `@extends`, `@section` y `@yield` para no repetir el HTML común; a sacar el menú a una vista parcial con `@include`; y a crear un componente con `@props` y `$slot` para usarlo como `<x-card>`.
- **Qué me ha costado más:** Entender que en Blade los puntos son carpetas, y que `asset()` solo funciona con archivos dentro de `public/`.
- **Qué haría diferente / dudas pendientes:** Organizaría las carpetas desde el principio y no dejaría versiones antiguas del código en el mismo archivo. Me queda pendiente ver la diferencia entre componentes anónimos (solo vista) y componentes con clase PHP.

---
