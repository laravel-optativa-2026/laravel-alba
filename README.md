# 📘 Proyecto Laravel — Alba Sandoval Galeote

> **Curso:** 2º DAM · **Módulo:** Optativa de Laravel · **Curso académico:** 2026-2027

Este repositorio contiene la aplicación Laravel que estoy desarrollando siguiendo los temas de autoformación, junto con la documentación de cada tema: pasos seguidos, comandos empleados, capturas de pantalla, problemas encontrados y cómo los he resuelto.

- **Laravel 12** con **PHP 8.3**, montado con **Docker** (nginx + PHP-FPM + MySQL 8).
- La web se ve en <http://localhost:8080>.

---

## 📂 Estructura del repositorio

```
├── README.md                  ← Esta portada (índice de tema)
├── proyecto/
│   ├── docker-compose.yml     ← Contenedores: php, nginx y mysql
│   ├── docker/                ← Configuración de nginx, PHP y MySQL
│   └── src/
│       └── laravel/           ← Aplicación Laravel
├── docs/
│   ├── PLANTILLA-TEMA.md      ← Plantilla: cópiala para cada tema nuevo
│   ├── GUIA-MARKDOWN.md       ← Chuleta de Markdown
│   ├── temaXX-nombre.md       ← Documentación de cada tema
│   └── img/
│       └── temaXX/            ← Capturas de cada tema
└── .github/
    └── pull_request_template.md
```

---

## 📑 Índice de temas

| Tema | Título | Estado |
|:----:|--------|:------:|
| 01 | [Instalación con Docker](docs/tema01-instalacion.md) | ✅ |
| 02 | [Vistas con Blade](docs/tema02-Blade.md) | 🚧 |
| 03 | [Blade: layouts, parciales y componentes](docs/tema03-Blade-componentes.md) | 🚧 |
| 04 | [Migraciones y modelos](docs/tema04-migraciones-modelos.md) | 🚧 |
| 4.2 | [Actividad: migraciones y modelo `Employee`](docs/actividad04-2-employees.md) | 🚧 |
| 05 | [Controladores y primer circuito MVC](docs/tema05-controladores.md) | 🚧 |
| 5.2 | [Relaciones uno a muchos: usuarios y recursos](docs/tema05-2-relaciones.md) | 🚧 |
| 5.3 | [Actividad: controladores y rutas con `employees`](docs/tema05-actividad-employees.md) | 🚧 |

> Estados: ⏳ pendiente · 🚧 en curso · ✅ terminado · 🔁 corregido tras revisión

---

## 🔑 Primera vez: acceder al repositorio

1. Acepta la invitación que te ha llegado por correo (o en <https://github.com/notifications>).
2. Clona el repositorio en tu equipo:
   ```bash
   git clone https://github.com/laravel-optativa-2026/laravel-alba.git
   cd laravel-alba
   ```
3. Configura tu nombre y tu correo en Git (solo la primera vez en cada ordenador; usa el correo de tu cuenta de GitHub):
   ```bash
   git config --global user.name "Alba"
   git config --global user.email "tu-correo@ejemplo.com"
   ```

> ℹ️ La rama `main` está protegida: **no se pueden subir cambios directamente a ella**. Todo el trabajo se hace en una rama por tema y llega a `main` mediante un Pull Request que el profesor debe aprobar.

---

## 🚀 Cómo trabajar cada tema

1. **Comprueba en qué rama estás** antes de empezar (sale marcada con `*`):
   ```bash
   git branch
   ```
2. **Actualiza tu repositorio y crea la rama del tema:**
   ```bash
   git checkout main
   git pull
   git checkout -b tema05
   ```
   > Si el tema nuevo necesita el código del anterior y este aún no está aprobado en `main`, crea la rama desde la del tema anterior: `git checkout tema04` y luego `git checkout -b tema05`.
3. **Crea el documento del tema** copiando la plantilla:
   ```bash
   cp docs/PLANTILLA-TEMA.md docs/tema05-nombre.md
   mkdir -p docs/img/tema05
   ```
   Nombra las capturas **en minúsculas** (`servicios.png`, no `SERVICIOS.PNG`): GitHub distingue mayúsculas y minúsculas y, si no coinciden con el `.md`, las imágenes no se ven.
4. **Trabaja y documenta a la vez.** Copia los comandos y los errores en el momento en que aparecen.
5. **Haz commits frecuentes** con mensajes claros:
   ```bash
   git status
   git add .
   git commit -m "Tema 05: descripción corta de lo que he hecho"
   git push -u origin tema05
   ```
   El `-u` solo hace falta en el primer `push` de cada rama; después basta con `git push`.
6. **Al terminar, abre un Pull Request** de `tema05` hacia `main` en GitHub y rellena la plantilla que aparece automáticamente.
7. **Corrige lo que indique el profesor** en los comentarios del Pull Request (nuevos commits en la misma rama). Cuando esté aprobado, pulsa **Merge pull request**.
8. **Actualiza el estado del tema** en el índice de este README.

### Si he hecho cambios en la rama equivocada

- **Sin commit todavía:** los cambios se vienen contigo al cambiar de rama.
  ```bash
  git checkout -b tema05        # o: git checkout tema05 si ya existe
  ```
- **Con commit pero sin push:** se lleva el commit a la rama correcta y se quita de la otra.
  ```bash
  git branch tema05
  git reset --hard HEAD~1
  git checkout tema05
  ```

---

## 🐳 Poner en marcha el proyecto

Con **Docker Desktop abierto**, desde la carpeta `proyecto/`:

```bash
cd proyecto
docker compose up -d            # arrancar los contenedores
docker compose down             # apagarlos al terminar
docker compose up --build -d    # solo si cambia el Dockerfile o el docker-compose.yml
```

Para ejecutar comandos de Artisan dentro del contenedor de PHP:

```bash
docker compose exec php sh -c "cd laravel && php artisan migrate"
docker compose exec php sh -c "cd laravel && php artisan view:clear"
```

> ⚠️ En **Git Bash** no uses `-w /var/www/html/laravel`: Git Bash convierte la ruta a una de Windows y Docker da el error `Cwd must be an absolute path`. Usa la forma de arriba con `sh -c`, o escribe la ruta con doble barra (`//var/www/html/laravel`).

Para entrar en MySQL como root (contraseña del `docker-compose.yml`):

```bash
docker compose exec mysql mysql -uroot -p
```

### Tras clonar el repositorio en otro equipo

```bash
cd proyecto
docker compose up --build -d
docker compose exec php sh -c "cd laravel && composer install"
cp src/laravel/.env.example src/laravel/.env      # y rellenar DB_PASSWORD
docker compose exec php sh -c "cd laravel && php artisan key:generate"
docker compose exec php sh -c "cd laravel && php artisan migrate"
```

> ⚠️ **Nunca subas el archivo `.env`** ni la carpeta `vendor/`. El `.gitignore` de Laravel ya los excluye; no lo modifiques.
