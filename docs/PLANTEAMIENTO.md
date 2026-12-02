# Planteamiento del sistema — Sitio web de la carrera ISC

**Proyecto final de Programación Web (ISC-305)** · UNAH Campus Choluteca · Desarrollado por Ssamir Núñez · Entrega: 11 de diciembre de 2026

## 1. El problema

La carrera de Ingeniería en Sistemas Computacionales del Campus Choluteca no tiene un sitio web propio. Una carrera que forma profesionales de software depende de publicaciones sueltas para informar a sus estudiantes ("en casa de herrero, cuchillo de palo").

Además, procesos internos como el censo de clases se llevan en hojas de Excel, con datos escritos de formas distintas ("LAB IS", "LABIS", "LabIS 2"; "10:00am", "12:00m") y choques de laboratorio que se detectan a mano.

## 2. La propuesta

Un sitio web oficial de la carrera con dos partes:

1. **Sitio público**, sin iniciar sesión, para estudiantes, aspirantes y visitantes: muestra quiénes somos, qué hacemos, quién enseña y qué clases se abren.
2. **Panel administrativo**, con inicio de sesión para docentes y directiva, donde se administra el contenido y se llevan los procesos de la carrera, empezando por la apertura de clases.

El sitio usa la identidad visual de la UNAH (colores y tipografía del portal de registro) y los logos de la carrera y del campus, sin copiar el arte oficial de la universidad.

## 3. Sitio público

| Página | Qué muestra |
|---|---|
| **Inicio** | Carrusel de fotos de las actividades destacadas de la carrera, bienvenida, accesos rápidos, últimas noticias, próximos eventos, alumno del periodo y alumno del mes |
| **La carrera** | Presentación, **historia** (aprobada por el Consejo Universitario en abril de 2018, inicio en el III PAC 2018, primera promoción en 2023, 5.º aniversario en 2023), **líneas de investigación**, perfil profesional, conocimientos, aptitudes y aspectos curriculares (5 años, licenciatura, práctica de 800 horas) |
| **Maestros** | Directorio de docentes con foto, títulos, trayectoria, áreas que dominan y clases que pueden impartir. Distingue docente de planta y colaborador externo |
| **Certificado en Desarrollo Web** | Certificado Universitario en Programación con Orientación a Desarrollo Web que ofrece el Departamento de Ingeniería en Sistemas del campus (coordinador: Ing. Dorian Ordóñez) |
| **Plan de estudio (flujograma interactivo)** | Las 53 asignaturas dibujadas como en el flujograma oficial: 5 años por 3 periodos, cada una con el color de su área del conocimiento y flechas hacia sus requisitos. Al tocar una asignatura se resaltan **sus requisitos** (lo que debe aprobarse antes) y **lo que habilita** (lo que se puede llevar después), y se abre su ficha con UV, área y docentes que la imparten. Se puede filtrar por área y ver una vista de lista en el celular |
| **Noticias** | Avisos por categoría (aviso, académico, convocatoria, logro) |
| **Eventos** | Actividades próximas con fecha y lugar |
| **Actividades** | Galería de lo que la carrera ya realizó: ferias, charlas, giras, competencias, con sus fotos |
| **Clases aperturadas** | Tablero del periodo con asignatura, sección, docente, días, hora y laboratorio. No muestra cupos ni enlaza al registro de la UNAH |
| **Reconocimientos** | Alumno del periodo (mejor índice), mejor alumno de cada clase (mejor nota de cada sección) y alumno del mes (evaluación de docentes) |

### La página de inicio

Es la portada de la carrera, así que se diseña para que se vea viva:

1. **Encabezado** con logos y menú, y botón "Iniciar sesión".
2. **Carrusel a todo el ancho** con fotos de las actividades marcadas como destacadas. Cada diapositiva lleva el título de la actividad, la fecha y un botón "Ver fotos" que abre su galería. Avanza solo, se puede pausar y funciona con teclado.
3. **Bienvenida** a la carrera con un botón azul ("Conozca la carrera") y uno amarillo ("Clases aperturadas").
4. **Últimas noticias**, en tarjetas con etiqueta amarilla de categoría.
5. **Próximos eventos.**
6. **Reconocimientos**: alumno del periodo, alumno del mes y un enlace a los mejores alumnos de cada clase.
7. **Pie de página** azul con logos, enlaces rápidos y créditos.

Las fotos se administran desde el panel: el editor crea una actividad, sube sus fotos, las ordena y marca la actividad como destacada para que aparezca en el carrusel.

## 4. Panel administrativo

### Roles

| Rol | Qué hace |
|---|---|
| Administrador | Todo: usuarios, roles, papelera, bitácora y aprobación de perfiles |
| Jefe de departamento | Aprueba o devuelve la propuesta de secciones, ingresa el horario oficial y lo publica |
| Coordinador | Registra la demanda del sondeo y arma la propuesta de secciones |
| Directiva | Registra el alumno del periodo, publica los mejores alumnos de cada clase y conduce el alumno del mes |
| Docente | Propone cambios a su perfil, registra al mejor alumno de sus secciones y evalúa estudiantes para el alumno del mes |
| Editor | Noticias, eventos y galería de actividades |

Los permisos detallados están en [`ROLES_Y_PERMISOS.md`](ROLES_Y_PERMISOS.md).

### Procesos principales

**Apertura de clases** (reemplaza el Excel del coordinador)

1. Se registra, por asignatura, el resultado del sondeo a los estudiantes y la demanda del periodo.
2. El coordinador arma la propuesta: secciones con docente, laboratorio, días y hora.
3. El sistema detecta los problemas mientras se arma: dos secciones en el mismo laboratorio a la misma hora, un docente en dos lugares a la vez, más estudiantes que sillas, o una clase demandada sin sección.
4. El coordinador envía la propuesta sin errores al jefe de departamento.
5. El jefe la aprueba o la devuelve con un comentario.
6. Aprobada, el jefe ingresa el horario oficial y la publica en el tablero.
7. La bitácora registra quién propuso, quién aprobó y cuándo.

**Perfil de los docentes**

El docente propone cambios a su perfil (trayectoria, foto, títulos y clases que puede impartir; sus áreas se calculan de esas clases). El administrador los revisa y, al aprobarlos, se publican en el directorio.

**Alumno del periodo**

La directiva registra al estudiante con el mejor índice del periodo anterior. Durante el I PAC 2027 se muestra el del III PAC 2026.

**Mejor alumno de cada clase**

Al terminar el periodo, cada docente registra al estudiante con la mejor nota final de cada una de sus secciones (debe ser nota de aprobado). La directiva lo publica si el estudiante dio su consentimiento. En el sitio se muestran agrupados por asignatura, con sección y docente, sin mostrar la nota.

**Alumno del mes**

1. La directiva abre la convocatoria del mes.
2. Los docentes evalúan a los estudiantes con una rúbrica de 1 a 5: participación, responsabilidad, actitud y colaboración.
3. Al cerrar, el sistema calcula los promedios. Solo entran estudiantes con al menos dos evaluaciones.
4. La directiva aprueba al ganador.
5. Se publica solo si el estudiante dio su consentimiento para aparecer con nombre y foto.

**Laboratorios**

Catálogo de los 4 laboratorios con medidas, capacidad y plano 2D de sillas. Un modelo 3D queda como mejora opcional.

### Reglas generales

- Nada se borra de verdad: lo eliminado va a una **papelera** y el administrador puede restaurarlo.
- Toda acción importante queda en la **bitácora**.
- Los datos de demostración llevan la etiqueta **"Dato de ejemplo"**.
- El número de cuenta de los estudiantes nunca es público.

## 5. Tecnologías y forma de trabajo

| Capa | Tecnología |
|---|---|
| Backend | API REST en Laravel 13, PHP 8.3 y MySQL |
| Seguridad | Laravel Sanctum con tokens, login por usuario o correo, límite de intentos y roles |
| Frontend | Angular 19 con SSR y Signals |
| Pruebas | Colección de Postman |
| Versiones | GitHub (`Sitio-Web-ISC-UNAH`), un commit por funcionalidad |

**Organización en 5 módulos**, cada uno con su CRUD, más un núcleo de seguridad:

| | Módulo | CRUD principal |
|---|---|---|
| Núcleo | Seguridad y auditoría | Usuarios |
| 1 | Plan de estudio | Asignaturas (y áreas) |
| 2 | Maestros | Docentes (y títulos) |
| 3 | Comunicación | Noticias (y eventos y actividades con galería) |
| 4 | Apertura de clases | Secciones (y periodos, laboratorios y demanda) |
| 5 | Reconocimientos | Estudiantes (y alumno del periodo, mejor alumno de cada clase, alumno del mes) |

Todos los listados tienen **paginación**, búsqueda y orden, y ningún archivo de código pasa de 200 líneas. Detalle en [`ARQUITECTURA.md`](ARQUITECTURA.md).

Cada tabla se crea completa en una sola migración: no hay migraciones incrementales. El detalle de las tablas está en [`MODELO_DE_DATOS.md`](MODELO_DE_DATOS.md) y el diseño visual en [`GUIA_DE_ESTILO.md`](GUIA_DE_ESTILO.md).

## 6. Alcance para la entrega

| Prioridad | Incluye |
|---|---|
| Esencial | Login y roles, usuarios, bitácora y papelera, docentes y directorio de Maestros, asignaturas, noticias, eventos, galería de actividades e inicio con carrusel |
| Alta | Periodos y laboratorios, demanda, propuesta con detección de choques, aprobación y tablero público, alumno del periodo, mejor alumno de cada clase |
| Media | Perfil editado por el docente con aprobación, alumno del mes completo |
| Extra | Plano 2D de sillas, modelo 3D de laboratorios |

Lo que no se alcance se documenta como segunda fase.

## 7. Pendientes

- Capacidad exacta de cada laboratorio (contar sillas) y medidas de LAB IS 3.
- Confirmar qué docente puede impartir cada clase (ver `datos/AREAS_Y_DOCENTES.md`; las filas `por_confirmar` de `datos/asignatura_docente.csv` se dedujeron por área).
- Descargar las fotos de las 53 actividades obtenidas de las páginas de Facebook de la carrera y del campus (`datos/actividades.csv`).
- Misión y visión de la carrera (el perfil de la VOAE no las trae).
- Decidir cómo guarda el frontend la sesión: token de Sanctum o cookies, según la advertencia de la guía de seguridad.
