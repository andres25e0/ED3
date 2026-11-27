# Miraculous · Reseñas de temporadas

Aplicación web transaccional en **PHP 8 (POO + MVC)** para consultar las temporadas de *Miraculous: Las aventuras de Ladybug* y administrar reseñas con calificación.

Evidencia de desempeño Unidad 3: Desarrollo de Back-end · Aplicaciones Web
Universidad Politécnica del Estado de Morelos (UPEMOR) · Ingeniería en Tecnologías de la Información e Innovación Digital

## Integrantes

| # | Nombre del alumno | Matrícula |
|---|-------------------|-----------|
| 1 | Arenal Araujo José Manuel | AAJO252151 |
| 2 | Poluceno Quevedo Karla Nicole | PQKO251689 |
| 3 | Popoca Cortez Andrés Cuauhtémoc | PCAO251301 |

## Tecnologías

- PHP 8 con POO y patrón MVC (Entidad, Repositorio, Controlador, Singleton y Logger)
- Apache con Front Controller en `public/index.php` (`.htaccess` con mod_rewrite)
- MariaDB con PDO y consultas preparadas
- HTML5 semántico, Bootstrap 5, CSS propio y JavaScript

## Instalación (XAMPP)

1. Copiar la carpeta del proyecto en `C:\xampp\htdocs\` e iniciar Apache y MySQL.
2. Ejecutar `database/miraculous_db.sql` en MariaDB (en DBeaver: abrir el script y ejecutarlo con Alt+X).
3. Si es necesario, cambiar el usuario y la contraseña de la BD en `src/persistence/MyConnection.php` (por defecto `root` sin contraseña).
4. Abrir `http://localhost/<carpeta-del-proyecto>/`.

**Usuario de prueba:** `admin@miraculous.com` / `Ladybug2026`

## Secciones y rutas

| Ruta | Descripción | Acceso |
|------|-------------|--------|
| `/` | Portada digital: propósito del sistema, datos académicos y del equipo | Público |
| `/temporadas/main` | Temporadas (consulta pública; agregar, editar y eliminar con sesión) | Público / Sesión |
| `/resenas/main` | CRUD de reseñas | Sesión |
| `/usuarios/main` | CRUD de usuarios | Sesión |
| `/login` · `/logout` | Inicio y cierre de sesión | — |

## Estructura

```
public/      Punto de entrada (index.php) y recursos estáticos: css/, js/, imagenes/
src/         FrontController, loader, controladores, persistencia (PDO, entidades, repositorios) y utilidades (logger)
view/        Vistas: static/ (cabecera, menú, pie), season/, review/, user/ y home.php
database/    Script SQL de la base de datos
logs/        Bitácora que genera SimpleLogger
docs/        Material de apoyo
```
