# Áreas de la carrera y docentes

Las áreas son las **8 áreas del conocimiento oficiales** del flujograma de Ingeniería en Sistemas Computacionales (UNAH), con su color. Los datos que carga el seeder están en `areas.csv`, `plan_estudio_isc_2026.csv` (columnas `area` y `columna`) y `asignatura_docente.csv`.

## Áreas y sus asignaturas

| Área | Color | Asignaturas | Docentes |
|---|---|---|---|
| **Ingeniería de Software** | `#B6D7A8` | ISC-101 Introducción a la Ingeniería en Sistemas Computacionales, ISC-102 Programación Estructurada, ISC-103 Programación Orientada a Objetos, ISC-204 Paradigmas de Programación, ISC-305 Programación Web, ISC-306 Análisis de Requerimientos, ISC-407 Programación Móvil, ISC-408 Ingeniería del Software, ISC-409 Calidad de Software | Dorian, Ibis, Jessica, Oscar, Villanueva |
| **Teoría y Metodologías de la Computación** | `#6D9EEB` | ISC-211 Estructuras de Datos, ISC-312 Teoría de la Computación, ISC-313 Compiladores, ISC-414 Inteligencia Artificial, ISC-415 Tecnologías Emergentes | Dorian |
| **Administración de la Información** | `#F4CCCC` | ISC-321 Fundamentos de Base de Datos, ISC-422 Administración de Base de Datos, ISC-423 Ciencia de Datos | Ibis, Oscar, Villanueva |
| **Infraestructura de TI** | `#B4A7D6` | ISC-331 Redes de Datos I, ISC-333 Sistemas Operativos I, ISC-332 Redes de Datos II, ISC-334 Sistemas Operativos II, ISC-336 Diseño Digital, ISC-435 Administración de Servidores, ISC-437 Arquitectura de Computadoras | Dorian, Ibis, Iván, Oscar, Villanueva, Víctor |
| **Computación Empresarial** | `#FFF2CC` | ISC-341 Sistemas de Información, ISC-442 Seguridad Informática, ISC-443 Industria de TI, ISC-445 Proyectos de TI, ISC-544 Auditoría Informática, ISC-546 Ejecución de Proyectos de TI | Ibis, Jessica, Víctor |
| **Ciencias Básicas** | `#D0E0E3` | MM-110 Matemática I, MM-111 Geometría y Trigonometría, MM-201 Cálculo I, MM-211 Vectores y Matrices, MM-420 Matemática Discreta, MM-202 Cálculo II, FS-100 Física I, MM-401 Estadística I, FS-200 Física II | Dorian, Iván |
| **Formación Complementaria** | `#999999` | IN-102 Inglés II, IN-103 Inglés III, AGE-102 Administración, IE-326 Instalaciones Eléctricas para Centros de Datos, ISC-351 Contabilidad Financiera, ISC-552 Seminario de Investigación | Ibis, Iván, Oscar, Villanueva |
| **Formación General** | `#FFFFFF` | EG-011 Español General, SC-101 Sociología, IN-101 Optativa I: Campo de las Lenguas Extranjeras (Inglés I), FF-101 Filosofía, HH-101 Historia de Honduras, Optativa II: Campo de las Humanidades, Optativa III: Campo de las Artes y del Deporte, Optativa IV: Campo de las Ciencias Naturales, Práctica Profesional Supervisada | Otros departamentos |

## Docentes y sus áreas

Las áreas de cada docente se calculan de las clases que puede impartir.

| Docente | Tipo | Áreas |
|---|---|---|
| Ing. Dorian Adolfo Ordoñez Osorto | Planta | Ingeniería de Software · Teoría y Metodologías de la Computación · Infraestructura de TI · Ciencias Básicas |
| PhD. Wilson Octavio Villanueva Castillo | Planta | Ingeniería de Software · Administración de la Información · Infraestructura de TI · Formación Complementaria |
| Lic. Víctor Nahún Reyes Navas | Planta | Infraestructura de TI · Computación Empresarial |
| Ing. Oscar Omar Pineda | Planta | Ingeniería de Software · Administración de la Información · Infraestructura de TI · Formación Complementaria |
| Ing. Ibis | Planta | Ingeniería de Software · Administración de la Información · Infraestructura de TI · Computación Empresarial · Formación Complementaria |
| Ing. Jessica Nohely Avila Cruz | Planta | Ingeniería de Software · Computación Empresarial |
| Ing. Javier Iván Mendoza Aguilar | Externo | Infraestructura de TI · Ciencias Básicas · Formación Complementaria |

### Seminario de Investigación (ISC-552)

Por años, el **PhD. Villanueva** fue el único docente que impartió Seminario de Investigación. Ahora, por primera vez, la impartirá el **Ing. Ibis**. Los dos quedan como docentes que pueden impartirla.

## Pendientes

- Sin docente asignado: ISC-312 Teoría de la Computación, ISC-313 Compiladores, ISC-414 IA, ISC-415 Tecnologías Emergentes, ISC-442 Seguridad, ISC-544 Auditoría, ISC-305 Programación Web, ISC-407 Móvil, ISC-408, ISC-409, ISC-333, ISC-435, ISC-423.
- Nombre completo de Ibis.
- Confirmar las filas `por_confirmar` de `asignatura_docente.csv`.
- ISC-305 Programación Web: **4 UV** (confirmado; el flujograma indica 5 CA por error).
