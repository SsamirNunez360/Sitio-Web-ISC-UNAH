# Modelo de datos — Sitio web de la carrera ISC (UNAH Campus Choluteca)

Proyecto final de Programación Web (ISC-305). Este documento define las tablas, sus relaciones y las reglas de negocio antes de programar.

## Tecnologías

| Capa | Tecnología |
|---|---|
| Backend | API REST en **Laravel 13** con **PHP 8.3** (sin vistas Blade) |
| Base de datos | **MySQL** (`utf8mb4_unicode_ci`) |
| Autenticación | **Laravel Sanctum** con tokens Bearer; login con **usuario o correo**, a elección de quien inicia sesión |
| Frontend | **Angular 19** con SSR y Signals |
| Pruebas de la API | Colección de **Postman** en `postman/` |
| Control de versiones | Git y GitHub, un commit por funcionalidad |

## 1. Decisiones tomadas

| Tema | Decisión |
|---|---|
| Datos del censo (hojas Planificación y Demanda del Excel) | **Se ingresan a mano** desde formularios. No hay importación de Excel. Los datos de demostración se cargan con seeders. |
| Perfiles del directorio de Maestros | **El docente edita su perfil y el administrador aprueba** antes de publicar. |
| Alumno del mes | **Se incluye completo**: rúbrica de docentes, promedio automático, aprobación de la directiva y consentimiento del estudiante. |
| Sondeo a estudiantes | **Solo se registran los resultados** (el conteo por clase). El sondeo sigue haciéndose por el método actual. |
| Datos de demostración | Todo seeder con datos inventados lleva `es_demo = true` y el sitio muestra la etiqueta "Dato de ejemplo". |

**Pendiente:** capacidad exacta de cada laboratorio (contar sillas) y plan de estudio completo (requisitos y relación docente–asignatura).

## 2. Reglas de la base de datos

| Regla | Cómo se cumple |
|---|---|
| **Sin migraciones incrementales** | Cada tabla se crea **completa** en una sola migración `create_<tabla>_table`, con todas sus columnas, índices y claves foráneas. No existen migraciones `add_<columna>_to_<tabla>`. Por eso el esquema completo queda definido en este documento antes de programar. Si una tabla necesita otra columna, se **modifica su migración original** y la base local se reconstruye con `php artisan migrate:fresh --seed` (todos los datos de demostración salen de los seeders). Nunca se ejecuta `migrate:fresh` en producción. |
| **Capturar las fechas (timestamps)** | **Todas** las tablas llevan `$table->timestamps()` (`created_at`, `updated_at`), **incluidas las tablas pivote**, que se declaran con `->withTimestamps()` en las relaciones `belongsToMany`. Además, cada proceso guarda la fecha de sus pasos: `enviada_en`, `revisado_en`, `publicada_en`, `aprobado_en`, `consentimiento_en`. |
| **Borrado lógico (soft delete)** | **Todas** las tablas llevan `$table->softDeletes()` y su modelo usa el trait `SoftDeletes`, salvo las excepciones de abajo. `DELETE` nunca borra la fila: llena `deleted_at`, el registro desaparece de las consultas y queda en la **papelera**, desde donde el administrador lo restaura. |
| **Seguridad** | Rutas de escritura dentro de `auth:sanctum` con límite de solicitudes; permisos por rol con *Policies*; papelera, restauración y bitácora solo para `admin`. Detalle en [`ROLES_Y_PERMISOS.md`](ROLES_Y_PERMISOS.md). |
| **Responsables por registro** | Los modelos heredan de `App\Models\ModelBase` (abstracto), que declara `SoftDeletes` una sola vez y llena automáticamente `created_by` (quién creó), `updated_by` (último que actualizó o restauró) y `deleted_by` (quién eliminó). Son claves foráneas a `users`, el usuario sale de la sesión o del token de Sanctum y **no** están en `$fillable`: el cliente no puede enviarlos. Se elimina con `DB::transaction` + `lockForUpdate` y no se permite borrado definitivo. `User` no hereda de esta base. |
| **Auditoría (historial)** | Además, toda acción de crear, editar, borrar, restaurar, enviar, aprobar, devolver y publicar queda en `bitacoras` con usuario, fecha y valores antes y después. Así se conserva el historial completo, no solo el último responsable. |

**Excepciones al borrado lógico** (y por qué):

| Tabla | Motivo |
|---|---|
| `bitacoras` | Es el registro de auditoría: nunca se borra, ni lógica ni físicamente |
| `personal_access_tokens` | Es de Sanctum: el logout revoca el token borrándolo, como indica la guía de seguridad |
| Tablas pivote (`asignatura_docente`, `asignatura_requisitos`) | Se actualizan con `sync()`; el historial queda en la bitácora del registro padre |

**Detalles del borrado lógico que hay que respetar:**

- **Campos únicos.** Un registro en la papelera sigue ocupando su valor único (por ejemplo, el código `ISC-305` o un `username`). Si se intenta crear otro igual, la API responde **422** con el mensaje "Ya existe un registro con ese valor en la papelera; restáurelo", en lugar de fallar con un error de MySQL.
- **Registros relacionados.** `onDelete('cascade')` solo actúa en borrados físicos, así que no aplica al borrado lógico. Por eso **no se permite enviar a la papelera** un registro que otros registros activos están usando (por ejemplo, un laboratorio con secciones en una propuesta vigente o un docente con secciones asignadas): la API responde **409** explicando qué lo está usando.
- **Restaurar.** Al restaurar se valida que sus claves foráneas sigan activas; si el padre está en la papelera, se pide restaurar primero el padre.
- **Consultas públicas.** Eloquent excluye automáticamente lo que está en la papelera; nunca se usa `withTrashed()` fuera del módulo de papelera.

**Otras convenciones:**

- Tablas en español y en plural (`asignaturas`, `docentes`, `noticias`).
- Claves foráneas con el nombre `<tabla_singular>_id`, declaradas con `foreignId()->constrained()`.
- Fechas y horas en la zona `America/Tegucigalpa` (`APP_TIMEZONE`).

## 3. Diagrama entidad–relación

```mermaid
erDiagram
    roles ||--o{ users : tiene
    users |o--o| docentes : "cuenta de"
    docentes ||--o{ docente_titulos : tiene
    docentes ||--o{ perfil_solicitudes : propone
    docentes }o--o{ asignaturas : "puede impartir"
    areas ||--o{ asignaturas : agrupa
    asignaturas }o--o{ asignaturas : requisito
    periodos ||--o{ demandas : ""
    asignaturas ||--o{ demandas : ""
    periodos ||--o{ propuestas : ""
    propuestas ||--o{ secciones : contiene
    asignaturas ||--o{ secciones : ""
    docentes ||--o{ secciones : imparte
    espacios ||--o{ secciones : "se da en"
    espacios ||--o{ mesas : tiene
    periodos ||--o| alumnos_periodo : ""
    estudiantes ||--o{ alumnos_periodo : ""
    periodos ||--o{ convocatorias_mes : ""
    convocatorias_mes ||--o{ evaluaciones_mes : ""
    estudiantes ||--o{ evaluaciones_mes : ""
    docentes ||--o{ evaluaciones_mes : evalua
    secciones ||--o| mejores_seccion : ""
    estudiantes ||--o{ mejores_seccion : ""
    users ||--o{ bitacoras : genera
    users ||--o{ noticias : publica
    users ||--o{ eventos : publica
    eventos |o--o{ actividades : "se convierte en"
    actividades ||--o{ actividad_fotos : tiene
```

## 4. Tablas

### 4.1 Usuarios y acceso

**`roles`**

| Campo | Tipo | Notas |
|---|---|---|
| nombre | string(30), único | `admin`, `jefe_departamento`, `coordinador`, `directiva`, `docente`, `editor` |
| descripcion | string | Texto visible en la administración |

El seeder crea los 6 roles. Los permisos de cada rol están en [`ROLES_Y_PERMISOS.md`](ROLES_Y_PERMISOS.md).

**`users`**

| Campo | Tipo | Notas |
|---|---|---|
| name | string | |
| username | string(50), único | Solo letras, números, punto, guion y guion bajo (`regex:/^[A-Za-z0-9._-]+$/`); **nunca lleva `@`** |
| email | string, único | Correo institucional; se guarda en minúsculas |
| password | string | Hash |
| role_id | FK `roles` | Un rol por usuario |
| activo | boolean, def. true | Un usuario inactivo no puede iniciar sesión |

**Inicio de sesión con usuario o correo.** `POST /login` recibe un solo campo, `login`, más `password`:

```json
{ "login": "ssamir.nunez", "password": "********" }
{ "login": "ssamir.nunez@unah.hn", "password": "********" }
```

- Si `login` contiene `@` y es un correo válido (`filter_var(..., FILTER_VALIDATE_EMAIL)`), se busca por `email` (en minúsculas); si no, por `username`. Como el `username` no admite `@`, nunca hay ambigüedad.
- Si falla, la respuesta es siempre **401** con el mismo mensaje ("Credenciales inválidas"), sin decir si el usuario o correo existe.
- Un usuario con `activo = false` no puede iniciar sesión.
- El límite de intentos (`throttle:6,1`) se cuenta por IP **y** por el valor de `login` en minúsculas, para que no se pueda esquivar alternando usuario y correo de la misma cuenta.
- El token de Sanctum expira a las 2 horas, como indica la guía de seguridad.

> Un docente que también es coordinador o jefe de departamento tiene ese rol en `role_id` y además su cuenta enlazada en `docentes.user_id`. **El derecho a editar el propio perfil depende del enlace con `docentes`, no del rol.**

**`personal_access_tokens`** (Sanctum). Sin cambios.

### 4.2 Docentes y directorio de Maestros

**`docentes`**

| Campo | Tipo | Notas |
|---|---|---|
| user_id | FK `users`, nullable, único | Cuenta con la que el docente edita su perfil |
| nombre_completo | string | "Wilson Octavio Villanueva Castillo" |
| nombre_corto | string | "PhD. Villanueva" (como se le conoce) |
| tratamiento | enum: `Ing.`, `Lic.`, `PhD.`, `MSc.` | Se muestra antes del nombre |
| tipo | enum: `planta`, `externo` | Externo = colaborador de otra carrera |
| correo | string, nullable | |
| foto | string, nullable | Ruta en `storage/app/public/docentes` |
| trayectoria | text, nullable | Texto del perfil público |
| publicado | boolean, def. false | Solo los publicados salen en el directorio |
| es_demo | boolean, def. false | |

**`docente_titulos`**

| Campo | Tipo | Notas |
|---|---|---|
| docente_id | FK `docentes` | En cascada |
| grado | enum: `licenciatura`, `ingenieria`, `maestria`, `doctorado`, `diplomado` | |
| nombre | string | "Ingeniería en Sistemas" |
| institucion | string | |
| anio | smallint, nullable | |

**`areas`** (catálogo): `slug` único, `nombre`, `color` (hex, string(7)), `descripcion`, `orden`. Son las **8 áreas del conocimiento oficiales** del flujograma de la carrera, con el color que usa el flujograma; se cargan desde [`datos/areas.csv`](datos/areas.csv).

Las **áreas de un docente no se guardan aparte**: se calculan a partir de las asignaturas que puede impartir (cada asignatura pertenece a un área). Así no hay dos fuentes que se contradigan.

**`asignatura_docente`** (pivote, "puede impartir"): `docente_id`, `asignatura_id`, único por par, con timestamps. Se usa en el perfil público, para calcular las áreas del docente y para sugerir docentes en la propuesta de secciones. Datos iniciales en [`datos/asignatura_docente.csv`](datos/asignatura_docente.csv).

**`perfil_solicitudes`** — cambios que el docente propone a su perfil

| Campo | Tipo | Notas |
|---|---|---|
| docente_id | FK `docentes` | |
| datos | json | Los campos nuevos: trayectoria, foto, títulos y asignaturas que puede impartir |
| estado | enum: `pendiente`, `aprobada`, `rechazada` | |
| comentario | text, nullable | Motivo si se rechaza |
| revisado_por | FK `users`, nullable | |
| revisado_en | datetime, nullable | |

**Reglas**
- Un docente solo puede tener una solicitud `pendiente` a la vez.
- Al aprobar, el sistema copia `datos` a `docentes` (y sus tablas hijas) en una transacción y marca `publicado = true`.
- El administrador puede editar un perfil directamente sin solicitud.

### 4.3 Plan de estudio

Fuentes: plan de estudios de Ingeniería en Sistemas Computacionales (VOAE, última revisión marzo de 2026) y flujograma oficial de 3 periodos de la carrera (áreas, colores y posición de cada asignatura). Transcrito en [`datos/plan_estudio_isc_2026.csv`](datos/plan_estudio_isc_2026.csv), que usa el seeder: **53 asignaturas, 216 UV, 5 años de 3 periodos**, más la Práctica Profesional Supervisada.

**`asignaturas`**

| Campo | Tipo | Notas |
|---|---|---|
| codigo | string(10), único, nullable | "ISC-305". Nulo solo en optativas sin código y en la práctica |
| nombre | string | |
| uv | tinyint | Unidades valorativas (el plan las rotula "CA") |
| anio | tinyint (1–5) | Año del plan |
| periodo | tinyint (1–3) | Periodo dentro del año |
| columna | tinyint (1–5) | Columna que ocupa en el flujograma oficial; con `anio` y `periodo` ubica la asignatura en la malla interactiva |
| tipo | enum: `carrera`, `general`, `optativa`, `practica` | `carrera` = ISC-xxx e IE-326; `general` = matemáticas, física, inglés, humanidades |
| area_id | FK `areas` | Área de conocimiento a la que pertenece |
| es_laboratorio | boolean | Si requiere computadoras (lo define el coordinador) |

**`asignatura_requisitos`** (pivote reflexivo): `asignatura_id`, `requisito_id` (ambos FK `asignaturas`), único por par; no puede ser requisito de sí misma. La práctica profesional no usa esta tabla: su requisito es haber completado todo el plan.

Para el censo y la apertura de clases solo se usan las asignaturas de tipo `carrera` (y las generales que la carrera administra, como MM-420 o MM-211, si el coordinador las marca).

> **Corrección al plan:** el documento indica **MM-212** como requisito de Física I (FS-100), código que no existe. Confirmado: los requisitos son **MM-201 Cálculo I** y **MM-211 Vectores y Matrices**, y así queda en el CSV.

### 4.4 Periodos y espacios

**`periodos`**

| Campo | Tipo | Notas |
|---|---|---|
| anio | smallint | 2026 |
| numero | tinyint (1–3) | I, II o III PAC |
| nombre | string | "III PAC 2026" |
| fecha_inicio, fecha_fin | date | |
| es_actual | boolean | Solo uno en `true` |

Único por (`anio`, `numero`). El "periodo anterior" se obtiene ordenando por `anio` y `numero`.

**`espacios`** (laboratorios y aulas)

| Campo | Tipo | Notas |
|---|---|---|
| nombre | string, único | "LAB IS II" |
| tipo | enum: `laboratorio`, `aula` | |
| edificio | string, nullable | "Edificio 5" |
| capacidad | smallint | Sillas disponibles |
| largo_m, ancho_m | decimal(5,2), nullable | Medidas del espacio, para dibujar el plano 2D y el modelo 3D a escala |
| bloque | string, nullable | Espacios que comparten un mismo bloque físico (ej. LABIS1 y LABIS2) |
| activo | boolean | |
| es_demo | boolean | |

**`mesas`** — para el plano 2D de sillas (extra)

| Campo | Tipo | Notas |
|---|---|---|
| espacio_id | FK `espacios` | |
| etiqueta | string(10) | "M1", "M2" |
| x_m, y_m | decimal(5,2) | Esquina superior izquierda, en metros desde la esquina del laboratorio |
| largo_m, ancho_m | decimal(4,2) | 2.05 × 0.55 en LABIS2 |
| rotacion | smallint, def. 0 | 0 o 90 grados |
| puestos | tinyint | Sillas en esa mesa |

La capacidad del laboratorio puede calcularse como la suma de `puestos` de sus mesas. Con mesas (en lugar de filas y columnas) se puede dibujar tanto la cuadrícula de LABIS2 como la U de LABIS1.

Seeder inicial:

| nombre | edificio | largo × ancho | bloque | capacidad | Fuente de la capacidad |
|---|---|---|---|---|---|
| LAB INFORMATICA (LABINFO) | Edificio 5 | 9.92 × 7.41 m | — | 32 | Inventario de 32 CPU y 32 monitores |
| LAB IS (LABIS1) | — | ≈ 4.83 × 7.41 m | LABIS | 20 | Excel (el plano sugiere ≈ 13 puestos: revisar) |
| LAB IS II (LABIS2) | — | ≈ 5.09 × 7.41 m | LABIS | 15 | Excel (el plano sugiere ≈ 16 puestos) |
| LAB IS 3 | — | pendiente | — | 30 | Estimada desde el Excel |

**Fuente de las medidas:** proyecto final del Grupo 2 de Instalaciones Eléctricas para Centros de Datos (IE-326, Ing. Javier Iván Mendoza, agosto de 2026), que incluye planos de planta del Laboratorio de Informática, LABIS1, LABIS2 y la Biblioteca.

**Notas:**
- **LABIS1 y LABIS2 comparten un mismo bloque de 9.92 × 7.41 m**, dividido por una pared: LABIS2 a la izquierda (≈ 5.09 m de ancho) y LABIS1 a la derecha (≈ 4.83 m). Los anchos se midieron a escala sobre la vista aérea del Grupo 2, con un margen de unos ±10 cm.
- **Distribución según la vista aérea:**
  - **LABIS2:** 8 mesas de 2.05 × 0.55 m en 2 columnas y 4 filas, con pasillos de 70 cm. Cada mesa tiene 2 tomas dobles: unos **16 puestos**.
  - **LABIS1:** mesas pegadas a las paredes en forma de U: una superior de 3.38 × 0.75 m, una lateral y una inferior, con 13 tomas: unos **13 puestos**. No cuadra con los 20 del Excel; contar las sillas.
- LAB IS 3 no aparece en ese documento: medirlo.
- La capacidad se toma de las sillas o de los equipos, **no** del número de tomacorrientes (28 en Informática, 13 en LABIS1, 19 en LABIS2), porque una toma doble alimenta a dos equipos.
- Confirmar las capacidades contando sillas.

Con el catálogo se evita el problema de los nombres distintos ("LAB IS", "LABIS", "LabIS 2", "LABIS1"): el coordinador elige el espacio de una lista, no lo escribe.

### 4.5 Censo y apertura de clases

**`demandas`** — una fila por asignatura y periodo

| Campo | Tipo | Notas |
|---|---|---|
| periodo_id | FK `periodos` | Periodo que se planifica |
| asignatura_id | FK `asignaturas` | |
| estudiantes_actuales | smallint | De la hoja Demanda |
| primer_ingreso | smallint | |
| habilitados_nuevos | smallint | "Se habilitan ahora" |
| interesados_sondeo | smallint | Resultado del sondeo a estudiantes |
| se_abre | boolean, nullable | Decisión del coordinador |
| observacion | text, nullable | |
| registrado_por | FK `users` | |

Único por (`periodo_id`, `asignatura_id`).

Campos **calculados** (no se guardan, se devuelven en la API):
- `elegibles = estudiantes_actuales + primer_ingreso + habilitados_nuevos` *(verificar la fórmula con la hoja Demanda del Excel)*.
- `secciones_sugeridas = ceil(interesados_sondeo / capacidad del espacio más grande disponible)`.

**`propuestas`** — la propuesta de secciones del coordinador para un periodo

| Campo | Tipo | Notas |
|---|---|---|
| periodo_id | FK `periodos` | |
| estado | enum: `borrador`, `enviada`, `aprobada`, `devuelta` | |
| propuesto_por | FK `users` | Coordinador |
| enviada_en | datetime, nullable | |
| revisado_por | FK `users`, nullable | Jefe de departamento |
| revisado_en | datetime, nullable | |
| comentario_revision | text, nullable | Obligatorio al devolver |
| publicada_en | datetime, nullable | Cuando sale en el tablero público |

Transiciones permitidas:

```mermaid
stateDiagram-v2
    [*] --> borrador
    borrador --> enviada: coordinador envía (sin choques)
    enviada --> aprobada: jefe aprueba
    enviada --> devuelta: jefe devuelve con comentario
    devuelta --> enviada: coordinador corrige y reenvía
    aprobada --> [*]: jefe publica en el tablero
```

- Solo se edita en `borrador` o `devuelta`.
- Solo puede haber **una propuesta `aprobada` por periodo**.
- Cada transición se registra en `bitacoras` (quién, cuándo, estado anterior y nuevo).

**`secciones`**

| Campo | Tipo | Notas |
|---|---|---|
| propuesta_id | FK `propuestas` | En cascada |
| asignatura_id | FK `asignaturas` | |
| codigo_seccion | string(6) | "1000", "1100" |
| docente_id | FK `docentes`, nullable | Puede quedar sin asignar en borrador |
| espacio_id | FK `espacios` | |
| dias | string(20) | Códigos separados por coma: `Lu,Ma,Mi,Ju,Vi,Sa` |
| hora_inicio | time | Siempre `HH:MM` en 24 h (evita "12:00m" o "10:00am" como texto) |
| hora_fin | time | Mayor que `hora_inicio` |
| cupo | smallint | |

**Validaciones de la propuesta** (se ejecutan al guardar cada sección y otra vez al enviar):

| Regla | Tipo |
|---|---|
| Dos secciones en el **mismo espacio**, con al menos un día en común y horas que se traslapan (`a.inicio < b.fin` y `b.inicio < a.fin`) | Error: bloquea el envío |
| El **mismo docente** en dos secciones que se traslapan | Error |
| `cupo` mayor que la `capacidad` del espacio | Error |
| El docente no está en `asignatura_docente` para esa asignatura | Advertencia |
| La suma de cupos de una asignatura es menor que `interesados_sondeo` | Advertencia |
| Asignatura con `se_abre = true` sin ninguna sección | Advertencia |

El horario oficial que entrega el jefe de departamento se ingresa **editando las secciones de la propuesta aprobada** (solo el jefe puede hacerlo en ese estado) y luego se publica. El tablero público muestra las secciones de la propuesta `aprobada` con `publicada_en` no nulo.

### 4.6 Estudiantes y reconocimientos

**`estudiantes`**

| Campo | Tipo | Notas |
|---|---|---|
| nombre_completo | string | |
| numero_cuenta | string(13), único | **Privado**: nunca sale en la API pública |
| correo | string, nullable | |
| foto | string, nullable | |
| consentimiento | boolean, def. false | Acepta aparecer con nombre y foto |
| consentimiento_en | datetime, nullable | |
| es_demo | boolean | |

**`alumnos_periodo`** — mejor índice académico (objetivo)

| Campo | Tipo | Notas |
|---|---|---|
| periodo_id | FK `periodos`, único | Periodo **evaluado** |
| estudiante_id | FK `estudiantes` | |
| indice | decimal(5,2) | 0.00–100.00 |
| registrado_por | FK `users` | |

Regla de visualización: durante el periodo *N* el sitio muestra el registro del periodo *N − 1*. Ejemplo: en el I PAC 2027 se muestra el III PAC 2026. Si el estudiante no dio consentimiento, se muestra solo el nombre, sin foto.

**`mejores_seccion`** — mejor alumno de cada clase (objetivo)

| Campo | Tipo | Notas |
|---|---|---|
| seccion_id | FK `secciones`, único | La sección publicada del periodo; de ella salen asignatura, periodo y docente |
| estudiante_id | FK `estudiantes` | |
| nota | decimal(5,2) | Nota final de la clase, 0.00–100.00 |
| registrado_por | FK `users` | El docente de la sección |
| estado | enum: `pendiente`, `publicado` | |
| publicado_por | FK `users`, nullable | Directiva |
| publicado_en | datetime, nullable | |

Reglas:
- Solo el **docente asignado a la sección** registra a su mejor alumno, y solo cuando el periodo ya terminó (`fecha_fin` del periodo pasada).
- Uno por sección. Si hay empate en la nota, el docente elige a uno.
- La nota debe ser de aprobado (≥ 65) para poder registrarse.
- La directiva publica; solo se puede publicar si el estudiante dio su consentimiento.
- En el sitio público se muestran los mejores alumnos del periodo anterior, agrupados por asignatura, con nombre, foto (si hay consentimiento), sección y docente. La nota no se muestra.

**`convocatorias_mes`** — alumno del mes (subjetivo)

| Campo | Tipo | Notas |
|---|---|---|
| periodo_id | FK `periodos` | |
| anio, mes | smallint, tinyint | Único por (`anio`, `mes`) |
| estado | enum: `abierta`, `cerrada`, `aprobada`, `publicada` | |
| ganador_id | FK `estudiantes`, nullable | Se fija al aprobar |
| aprobado_por | FK `users`, nullable | Directiva |
| aprobado_en | datetime, nullable | |

**`evaluaciones_mes`** — una por docente y estudiante

| Campo | Tipo | Notas |
|---|---|---|
| convocatoria_id | FK `convocatorias_mes` | |
| estudiante_id | FK `estudiantes` | |
| docente_id | FK `docentes` | |
| participacion, responsabilidad, actitud, colaboracion | tinyint (1–5) | Rúbrica |
| comentario | text, nullable | Solo lo ve la directiva |

Único por (`convocatoria_id`, `estudiante_id`, `docente_id`).

Flujo y reglas:
1. La directiva abre la convocatoria del mes.
2. Cada docente evalúa a los estudiantes que propone (solo mientras está `abierta`).
3. La directiva la cierra. El sistema calcula por estudiante: `promedio = media de (p + r + a + c) / 4` de todas sus evaluaciones y el número de evaluaciones. Se ordena por promedio y, en empate, por número de evaluaciones.
4. Se exige un **mínimo de 2 evaluaciones** de docentes distintos para entrar en el ranking.
5. La directiva aprueba un ganador (normalmente el primero; puede elegir otro con comentario en la bitácora).
6. Solo se puede **publicar** si el ganador tiene `consentimiento = true`.

### 4.7 Contenido y auditoría

**`noticias`**

| Campo | Tipo | Notas |
|---|---|---|
| titulo | string(150) | |
| slug | string, único | Para la URL pública |
| categoria | enum: `aviso`, `academico`, `convocatoria`, `logro`, `general` | Se muestra como píldora amarilla |
| resumen | string(300) | Texto de la tarjeta |
| contenido | text | |
| imagen | string, nullable | |
| publicado_en | datetime, nullable | Nulo = borrador, no sale en el sitio |
| user_id | FK `users` | Autor |
| es_demo | boolean | |

**`eventos`** (actividades **próximas**)

| Campo | Tipo | Notas |
|---|---|---|
| titulo | string(150) | |
| descripcion | text | |
| fecha_inicio, fecha_fin | datetime | `fecha_fin` ≥ `fecha_inicio` |
| lugar | string | Puede ser un espacio del campus o texto libre |
| imagen | string, nullable | |
| user_id | FK `users` | |
| es_demo | boolean | |

**`actividades`** (actividades **ya realizadas**, con fotos; alimentan el carrusel del inicio)

| Campo | Tipo | Notas |
|---|---|---|
| titulo | string(150) | "Feria de proyectos III PAC 2026" |
| slug | string, único | |
| descripcion | text, nullable | |
| fecha | date | Fecha en que se realizó |
| evento_id | FK `eventos`, nullable | Si la actividad se anunció antes como evento |
| destacada | boolean, def. false | Las destacadas salen en el carrusel del inicio |
| publicado | boolean, def. false | |
| user_id | FK `users` | |
| es_demo | boolean | |

**`actividad_fotos`**

| Campo | Tipo | Notas |
|---|---|---|
| actividad_id | FK `actividades` | En cascada |
| ruta | string | `storage/app/public/actividades/...` |
| pie | string(200), nullable | Texto bajo la foto y `alt` |
| orden | smallint | Orden en la galería; la de menor orden es la portada |

Reglas de las fotos: solo JPG, PNG o WEBP, máximo 3 MB y 20 fotos por actividad. Se recomienda subirlas a unos 1600 px de ancho. Fotos donde aparezcan estudiantes reconocibles se publican solo con autorización de la carrera.
- **`bitacoras`** — `user_id`, `accion` (`crear`, `editar`, `eliminar`, `restaurar`, `enviar`, `aprobar`, `devolver`, `publicar`, `login`), `modelo`, `modelo_id`, `antes` json, `despues` json, `ip`. Sin borrado.
- **Papelera**: muestra los registros borrados de **todas** las tablas con borrado lógico, filtrables por tipo, y permite restaurarlos.

## 5. Rutas API nuevas (resumen)

Públicas (sin token):

| Método | Ruta | Devuelve |
|---|---|---|
| GET | `/maestros` y `/maestros/{id}` | Docentes con `publicado = true`, títulos, áreas y asignaturas |
| GET | `/tablero?periodo_id=` | Secciones publicadas: asignatura, código, sección, docente, días, horas, espacio |
| GET | `/reconocimientos/actual` | Alumno del periodo anterior, mejores alumnos de cada clase del periodo anterior y alumno del mes publicado |
| GET | `/inicio` | Carrusel (actividades destacadas), últimas noticias, próximos eventos y reconocimientos, en una sola respuesta |
| GET | `/actividades` y `/actividades/{slug}` | Galería de actividades publicadas con sus fotos |
| GET | `/noticias`, `/noticias/{slug}`, `/eventos`, `/asignaturas` | Contenido publicado |
| GET | `/malla` | Plan completo para el flujograma: asignaturas con año, periodo, columna, UV, área (con color) y requisitos, en una sola respuesta |
| GET | `/periodos`, `/espacios` | Catálogos de lectura |

Con token (los permisos exactos están en `ROLES_Y_PERMISOS.md`):

| Recurso | Rutas |
|---|---|
| Usuarios | `apiResource /usuarios` (CRUD completo) |
| Perfil propio | `GET/POST /mi-perfil/solicitudes` · `PUT /perfil-solicitudes/{id}/aprobar` · `PUT .../rechazar` |
| Periodos, espacios, áreas, estudiantes | `apiResource` |
| Noticias, eventos, actividades | `apiResource` · `POST /actividades/{id}/fotos` · `DELETE /actividad-fotos/{id}` · `PUT /actividades/{id}/fotos/orden` |
| Demandas | `apiResource /demandas` (filtro por periodo) |
| Propuestas | `apiResource /propuestas` · `POST /propuestas/{id}/enviar` · `/aprobar` · `/devolver` · `/publicar` · `GET /propuestas/{id}/validar` |
| Secciones | `apiResource /propuestas/{id}/secciones` |
| Alumno del periodo | `apiResource /alumnos-periodo` |
| Mejor alumno de cada clase | `GET /mis-secciones` (docente) · `apiResource /mejores-seccion` · `POST /mejores-seccion/{id}/publicar` |
| Alumno del mes | `apiResource /convocatorias-mes` · `POST .../cerrar` · `/aprobar` · `/publicar` · `GET .../ranking` · `apiResource /convocatorias-mes/{id}/evaluaciones` |

## 6. Orden de commits

Un commit por funcionalidad. Cada CRUD incluye migración, modelo, Form Requests, Resource, controlador con paginación, rutas, seeder y sus pruebas en Postman. El frontend se construye **por módulo**, justo después de su backend, para tener partes completas y visibles desde el inicio. Organización en módulos y reglas de código en [`ARQUITECTURA.md`](ARQUITECTURA.md).

| # | Commit | Estado |
|---|---|---|
| — | Crear proyecto Laravel · Documentación del proyecto | Hecho |
| 1 | Roles, usuarios y login con Sanctum (usuario o correo) | Hecho |
| 2 | CRUD de usuarios con paginación, búsqueda, filtros y permisos por rol | Hecho |
| 3 | Bitácora de auditoría automática y papelera con restauración | Hecho |
| 4 | Módulo 1 · CRUD de áreas del conocimiento | Hecho |
| 5 | Módulo 1 · CRUD de asignaturas con requisitos, seeder del plan 2026 y `GET /malla` | |
| 6 | **Frontend** · Angular 19 con SSR, guía de estilo, encabezado, pie y login | |
| 7 | **Frontend** · "La carrera", plan de estudio y flujograma interactivo | |
| 8 | Módulo 2 · Docentes, títulos y clases que pueden impartir | |
| 9 | **Frontend** · Directorio de Maestros y perfil | |
| 10 | Módulo 2 · Solicitudes de cambio de perfil y aprobación | |
| 11 | Módulo 3 · Noticias y eventos | |
| 12 | Módulo 3 · Actividades con galería de fotos | |
| 13 | **Frontend** · Inicio con carrusel, noticias, eventos y galería | |
| 14 | Módulo 4 · Periodos, laboratorios y demanda | |
| 15 | Módulo 4 · Propuestas y secciones con detección de choques | |
| 16 | Módulo 4 · Flujo enviar, aprobar, devolver y publicar | |
| 17 | **Frontend** · Tablero público de clases aperturadas | |
| 18 | Módulo 5 · Estudiantes, alumno del periodo y mejor alumno de cada clase | |
| 19 | Módulo 5 · Alumno del mes | |
| 20 | **Frontend** · Reconocimientos | |
| 21 | **Frontend** · Panel administrativo de los 5 módulos | |
| 22 | SEO (sitemap, datos estructurados), Postman, `README.md` y `docs/` finales | |
| 23 | Extras: plano 2D y modelo 3D de laboratorios | |
