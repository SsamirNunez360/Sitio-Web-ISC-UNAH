# Arquitectura y reglas de código

Requisitos del docente para el proyecto final de ISC-305:

1. **5 módulos, cada uno con su CRUD.**
2. **Paginación** en las consultas de listado.
3. Proyecto en **Laravel** con frontend **SSR** (Angular 19 con Server-Side Rendering).
4. **Ningún archivo con más de 200 líneas**; la meta es 100–150.

## 1. Los 5 módulos

Además de los módulos hay un **núcleo**, que es la base de seguridad que todos usan.

| | Módulo | CRUD principal | Otras entidades y funciones |
|---|---|---|---|
| **Núcleo** | Seguridad y auditoría | Usuarios | Login con usuario o correo, logout y `me` con Sanctum · 6 roles · bitácora (solo lectura) · papelera y restauración |
| **1** | **Plan de estudio** | Asignaturas | Áreas (CRUD, 8 áreas oficiales con color) · requisitos · las 53 asignaturas del plan 2026 cargadas por seeder · **flujograma interactivo** (requisitos y lo que habilita cada clase) |
| **2** | **Maestros** | Docentes | Títulos (CRUD) · clases que puede impartir · áreas calculadas · cambios de perfil propuestos por el docente y aprobados por el admin |
| **3** | **Comunicación** | Noticias | Eventos (CRUD) · actividades (CRUD) con galería de fotos · carrusel del inicio |
| **4** | **Apertura de clases** | Secciones | Periodos y laboratorios (CRUD) · demanda del sondeo (CRUD) · propuesta con detección de choques · enviar, aprobar, devolver y publicar · tablero público |
| **5** | **Reconocimientos** | Estudiantes | Alumno del periodo (CRUD) · mejor alumno de cada clase (CRUD) · alumno del mes con evaluaciones de docentes |

Extras si sobra tiempo: plano 2D de sillas y modelo 3D (dentro del módulo 4).

## 2. Paginación, búsqueda y orden

Todo `index` del panel y de la parte pública devuelve resultados **paginados** con `paginate()` de Eloquent. Los parámetros son los mismos en todos los módulos:

| Parámetro | Ejemplo | Efecto |
|---|---|---|
| `page` | `?page=2` | Página que se pide |
| `per_page` | `?per_page=15` | Registros por página. Por defecto 10, máximo 50 |
| `buscar` | `?buscar=redes` | Busca en los campos de texto del recurso (nombre, código, título) |
| `orden` | `?orden=-created_at` | Campo por el que se ordena; con `-` es descendente. Solo campos permitidos |
| Filtros propios | `?area_id=3`, `?periodo_id=2`, `?categoria=aviso` | Según el recurso |

Respuesta (formato estándar de Laravel con API Resources):

```json
{
  "data": [ { "id": 1, "codigo": "ISC-305", "nombre": "Programación Web" } ],
  "links": { "first": "...?page=1", "last": "...?page=6", "prev": null, "next": "...?page=2" },
  "meta": { "current_page": 1, "per_page": 10, "total": 53, "last_page": 6 }
}
```

Para no repetir código, la búsqueda, el orden y el `per_page` viven en un **trait reutilizable** (`app/Models/Concerns/Filtrable.php`), que cada modelo usa declarando sus campos buscables y ordenables:

```php
// En el modelo
use Filtrable;
protected array $buscables = ['codigo', 'nombre'];
protected array $ordenables = ['codigo', 'nombre', 'anio', 'created_at'];

// En el controlador
$asignaturas = Asignatura::query()
    ->with('area')
    ->filtrar($request)               // buscar + orden del trait
    ->when($request->area_id, fn ($q, $id) => $q->where('area_id', $id))
    ->paginate($this->porPagina($request));

return AsignaturaResource::collection($asignaturas);
```

En Angular, cada tabla del panel y cada listado público tiene un componente de **paginador** reutilizable que lee `meta` y `links`.

## 3. Archivos cortos: cómo se reparte el código

Para que ningún archivo pase de 200 líneas, cada responsabilidad va en su propio archivo:

| Pieza | Responsabilidad | Ejemplo |
|---|---|---|
| **Controller** | Solo recibe, llama y responde (5 métodos cortos) | `Api/AsignaturaController.php` |
| **Form Request** | Validación de crear y de actualizar | `Requests/Asignatura/StoreAsignaturaRequest.php`, `UpdateAsignaturaRequest.php` |
| **API Resource** | Qué campos se devuelven en JSON (oculta los privados) | `Resources/AsignaturaResource.php` |
| **Policy** | Qué rol puede hacer qué | `Policies/AsignaturaPolicy.php` |
| **Service** | Lógica de negocio con varios pasos | `Services/Apertura/DetectorDeChoques.php`, `FlujoPropuesta.php` |
| **Trait** | Código compartido entre modelos | `Concerns/Filtrable.php`, `Concerns/RegistraBitacora.php` |
| **Rutas por módulo** | Un archivo de rutas por módulo, incluidos desde `api.php` | `routes/api/plan.php`, `maestros.php`, `comunicacion.php`, `apertura.php`, `reconocimientos.php` |
| **Seeder** | Uno por tabla; los datos largos se leen de CSV en `database/data/` | `AsignaturaSeeder.php` lee `plan_estudio_isc_2026.csv` |

En Angular 19:

| Pieza | Regla |
|---|---|
| Componentes | Plantilla (`.html`), estilos (`.scss`) y lógica (`.ts`) en archivos separados; un componente por pantalla o pieza |
| Servicios | Uno por recurso de la API (`asignaturas.service.ts`) |
| Modelos | Interfaces TypeScript en `models/` |
| Estado | Signals dentro del componente o del servicio |
| Compartidos | Paginador, tabla, buscador, confirmación de borrado y etiqueta "Dato de ejemplo" en `shared/` |

**Verificación antes de cada commit** (lista los archivos que pasan de 150 líneas):

```bash
find backend/app backend/routes backend/database frontend/src -type f \
  \( -name "*.php" -o -name "*.ts" -o -name "*.html" -o -name "*.scss" \) \
  -exec wc -l {} + | awk '$1 > 150 && $2 != "total"' | sort -rn
```

Si sale algún archivo, se divide antes de hacer el commit.

## 4. Estructura de carpetas

```
Sitio-Web-ISC-UNAH/
├── backend/                 Laravel 13 (API REST)
│   ├── app/
│   │   ├── Http/Controllers/Api/<Modulo>/
│   │   ├── Http/Requests/<Recurso>/
│   │   ├── Http/Resources/
│   │   ├── Models/ y Models/Concerns/
│   │   ├── Policies/
│   │   └── Services/<Modulo>/
│   ├── database/migrations, seeders, data/ (CSV)
│   └── routes/api.php y routes/api/<modulo>.php
├── frontend/                Angular 19 con SSR y Signals
│   └── src/app/
│       ├── core/            auth, interceptores, guards
│       ├── shared/          paginador, tabla, buscador, layout
│       ├── publico/         páginas del sitio público
│       └── panel/<modulo>/  pantallas administrativas
├── docs/                    planteamiento, modelo, permisos, estilo, arquitectura
├── postman/                 colección exportada (sin secretos)
└── README.md
```

## 5. Posicionamiento en buscadores (SEO)

Meta: aparecer al buscar "Ingeniería en Sistemas Computacionales UNAH Choluteca" o "Ingeniería en Sistemas Choluteca". Hoy no existe una página web dedicada a la carrera en Choluteca; solo aparecen PDF en dominios de la UNAH.

| Medida | Cómo |
|---|---|
| HTML completo para Google | Angular SSR |
| Una URL por contenido | `/actividades/:slug`, `/noticias/:slug`, `/plan-de-estudio/:codigo`, `/maestros/:id` |
| Títulos y descripciones | Servicio `Seo` con `Title` y `Meta` de Angular en cada página. Base: "Ingeniería en Sistemas Computacionales \| UNAH Campus Choluteca" |
| Datos estructurados | JSON-LD de schema.org (`CollegeOrUniversity` en el inicio, `Event` en eventos, `NewsArticle` en noticias) |
| Sitemap | `GET /sitemap.xml`, generado desde la API con todas las URL públicas |
| `robots.txt` | Permite todo menos `/panel` |
| Imágenes | `alt` descriptivo, tamaño adecuado y carga diferida |
| Enlaces externos | Poner `isccholuteca.com` en las páginas de Facebook de la carrera y del campus; pedir un enlace desde algún sitio de la UNAH |
| Seguimiento | Google Search Console verificado por registro TXT en Hostinger |

## 6. Despliegue

Dominio `isccholuteca.com` comprado en Hostinger (solo dominio, sin hosting). Instancia EC2 de AWS con IP elástica, Nginx, PHP 8.5 (la misma versión que en desarrollo) con Laravel 13, Node (Angular SSR con PM2), MySQL y HTTPS con Let's Encrypt. DNS: registros A de `@`, `www` y `api` hacia la IP elástica.
