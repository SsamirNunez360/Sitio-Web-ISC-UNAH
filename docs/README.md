# Documentación — Sitio web de la carrera ISC (UNAH Campus Choluteca)

Proyecto final de Programación Web (ISC-305).

| Documento | Contenido |
|---|---|
| [PLANTEAMIENTO.md](PLANTEAMIENTO.md) | Qué es el sistema: sitio público, panel administrativo, procesos y alcance |
| [ARQUITECTURA.md](ARQUITECTURA.md) | Los 5 módulos, paginación, reglas de archivos cortos, carpetas, SEO y despliegue |
| [MODELO_DE_DATOS.md](MODELO_DE_DATOS.md) | Tablas, relaciones, reglas de la base de datos, rutas de la API y orden de commits |
| [ROLES_Y_PERMISOS.md](ROLES_Y_PERMISOS.md) | Qué puede hacer cada rol en cada módulo |
| [GUIA_DE_ESTILO.md](GUIA_DE_ESTILO.md) | Colores, tipografía, componentes y uso de logos |
| [datos/](datos/) | Datos reales para los seeders: plan de estudio, áreas, docentes, actividades y noticias |

## Entorno de desarrollo

- PHP 8.5 (Homebrew) y Composer
- MySQL/MariaDB de XAMPP (base `isc_choluteca`)
- Laravel 13 con Sanctum en `backend/`
- Angular 19 con SSR en `frontend/` (Node 22 LTS)
