# Roles y permisos

Cada usuario tiene un rol (`users.role_id`). El público navega sin iniciar sesión. En el backend cada permiso se aplica con middleware o *Policies* de Laravel; en Angular, con *guards* y ocultando los botones que el rol no puede usar.

## Roles

| Rol | Quién es | En resumen |
|---|---|---|
| `admin` | Administrador del sitio | Todo, incluidos usuarios, papelera y bitácora |
| `jefe_departamento` | Jefe del departamento | Aprueba o devuelve propuestas, ingresa el horario oficial y publica el tablero |
| `coordinador` | Coordinador de la carrera | Registra la demanda y arma la propuesta de secciones |
| `directiva` | Miembros de la directiva | Alumno del periodo, publicación del mejor alumno de cada clase y alumno del mes |
| `docente` | Docente de la carrera o externo | Edita su perfil (con aprobación), registra al mejor alumno de sus secciones y evalúa para el alumno del mes |
| `editor` | Encargado de contenido | Noticias, eventos y galería de actividades |
| Público | Sin sesión | Solo lectura de lo publicado |

> Si un docente es coordinador o jefe, su rol es ese, pero conserva lo que puede hacer un docente (editar su perfil y evaluar) porque su cuenta está enlazada en `docentes.user_id`.

## Matriz de permisos

**L** = leer · **C** = crear · **E** = editar · **B** = borrar (papelera) · **✓** = puede · **—** = no puede · **propio** = solo sus propios registros

| Módulo / acción | Admin | Jefe | Coord. | Directiva | Docente | Editor | Público |
|---|---|---|---|---|---|---|---|
| **Usuarios y roles** | LCEB | — | — | — | — | — | — |
| **Papelera** (ver, restaurar) | ✓ | — | — | — | — | — | — |
| **Bitácora** (ver) | ✓ | L (solo propuestas) | — | — | — | — | — |
| **Noticias y eventos** | LCEB | L | L | L | L | LCEB | L publicadas |
| **Actividades y fotos (galería, carrusel)** | LCEB | L | L | L | L | LCEB | L publicadas |
| **Asignaturas y requisitos** | LCEB | LCE | L | L | L | — | L |
| **Periodos** | LCEB | LCE | L | L | L | — | L |
| **Espacios (laboratorios)** | LCEB | LCE | L | L | L | — | L |
| **Áreas (catálogo)** | LCEB | L | L | L | L | — | L |
| **Docentes: editar perfil directo** | LCEB | — | — | — | — | — | — |
| **Docentes: solicitar cambio de perfil** | — | propio | propio | propio | propio | — | — |
| **Docentes: aprobar o rechazar solicitud** | ✓ | — | — | — | — | — | — |
| **Directorio de Maestros** | L | L | L | L | L | L | L publicados |
| **Demanda (resultados del sondeo)** | LCEB | L | LCEB | L | — | — | — |
| **Propuesta: crear y editar secciones** | ✓ | — | ✓ (borrador o devuelta) | — | — | — | — |
| **Propuesta: enviar** | ✓ | — | ✓ | — | — | — | — |
| **Propuesta: aprobar o devolver** | ✓ | ✓ | — | — | — | — | — |
| **Propuesta: ajustar horario oficial** | ✓ | ✓ (aprobada) | — | — | — | — | — |
| **Propuesta: publicar en el tablero** | ✓ | ✓ | — | — | — | — | — |
| **Tablero de clases aperturadas** | L | L | L | L | L | L | L publicadas |
| **Estudiantes** | LCEB | — | — | LCE | L | — | — |
| **Alumno del periodo** | LCEB | — | — | LCE | L | — | L publicado |
| **Mejor alumno de cada clase: registrar** | ✓ | ✓ si es docente de la sección | ✓ si es docente de la sección | — | propio (sus secciones) | — | — |
| **Mejor alumno de cada clase: publicar** | ✓ | — | — | ✓ | — | — | L publicados |
| **Alumno del mes: abrir y cerrar convocatoria** | ✓ | — | — | ✓ | — | — | — |
| **Alumno del mes: evaluar** | — | ✓ si es docente | ✓ si es docente | — | ✓ | — | — |
| **Alumno del mes: ver ranking y comentarios** | ✓ | — | — | ✓ | — | — | — |
| **Alumno del mes: aprobar y publicar** | ✓ | — | — | ✓ | — | — | — |

## Reglas adicionales

- Un docente solo ve y edita **sus propias** evaluaciones del alumno del mes, y solo mientras la convocatoria está `abierta`.
- El número de cuenta del estudiante nunca aparece en respuestas públicas.
- Toda respuesta `403` devuelve `{ "message": "No tiene permiso para esta acción." }`.
- Un usuario con `activo = false` recibe `401` al iniciar sesión.
