# Guía de estilo — Sitio web de la carrera ISC

La estética toma como referencia el portal de registro de la UNAH (registro.unah.edu.hn) para que el sitio se reconozca como parte de la universidad, sin copiar su arte oficial.

> Los colores se tomaron de capturas de pantalla y son **aproximados**. Para confirmarlos: abrir el portal, clic derecho → *Inspeccionar* sobre cada bloque y copiar el valor de `background-color` o `color`.

## 1. Paleta

| Variable CSS | Color | Uso |
|---|---|---|
| `--isc-azul-titulo` | `#2B3A67` | Banda del título (hero) |
| `--isc-azul` | `#40649A` | Botón principal, bloques azules |
| `--isc-azul-oscuro` | `#12286B` | Bloques oscuros, texto sobre amarillo |
| `--isc-turquesa` | `#4E9AB8` | Bloques decorativos |
| `--isc-azul-pie` | `#30527F` | Pie de página |
| `--isc-amarillo` | `#F9CD46` | Botones secundarios, etiquetas, línea bajo la banda |
| `--isc-gris-fondo` | `#F6F7F9` | Secciones alternas |
| `--isc-texto` | `#444444` | Texto general |
| `--isc-enlace` | `#2F6F8A` | Enlaces (versión oscurecida del `#5AA0BE` original) |
| `--isc-exito` / `--isc-error` | `#2E7D32` / `#C62828` | Estados de formularios y validaciones |

### Contraste (WCAG AA pide 4.5:1 para texto normal)

| Combinación | Contraste | ¿Se puede usar para texto? |
|---|---|---|
| Texto `#444444` sobre blanco | 9.7 | Sí |
| Blanco sobre `#40649A` (botón) | 6.0 | Sí |
| Amarillo sobre `#2B3A67` (título del hero) | 7.3 | Sí |
| `#12286B` sobre amarillo (botón secundario) | 9.0 | Sí |
| Blanco sobre `#30527F` (pie) | 8.0 | Sí |
| Enlace original `#5AA0BE` sobre blanco | 2.9 | **No**: por eso se usa `#2F6F8A` (5.6) |
| Blanco sobre turquesa `#4E9AB8` | 3.2 | Solo títulos grandes (≥ 24 px) o decoración |

**Nunca** poner texto blanco sobre amarillo ni texto amarillo sobre blanco.

### Variables para `frontend/src/styles.scss`

```scss
:root {
  --isc-azul-titulo: #2B3A67;
  --isc-azul: #40649A;
  --isc-azul-oscuro: #12286B;
  --isc-turquesa: #4E9AB8;
  --isc-azul-pie: #30527F;
  --isc-amarillo: #F9CD46;
  --isc-gris-fondo: #F6F7F9;
  --isc-texto: #444444;
  --isc-enlace: #2F6F8A;
  --isc-exito: #2E7D32;
  --isc-error: #C62828;

  --isc-radio: 6px;
  --isc-radio-pildora: 999px;
  --isc-sombra: 0 2px 8px rgba(18, 40, 107, 0.08);
  --isc-ancho-max: 1200px;
  --isc-fuente: 'Montserrat', system-ui, sans-serif;
}
```

## 2. Tipografía

Fuente: **Montserrat** (Google Fonts, pesos 400, 600 y 700). Cargarla con `<link>` en `index.html` con `display=swap`.

| Elemento | Tamaño | Peso | Notas |
|---|---|---|---|
| Título del hero | 2.25 rem | 700 | Mayúsculas, amarillo |
| `h1` | 2 rem | 700 | `--isc-azul-oscuro` |
| `h2` | 1.5 rem | 700 | |
| `h3` | 1.25 rem | 600 | |
| Texto | 1 rem (16 px) | 400 | Interlineado 1.6 |
| Pequeño, etiquetas | 0.875 rem | 600 | |

## 3. Espaciado y retícula

- Escala de espacios: 4, 8, 16, 24, 32, 48, 64 px.
- Contenido centrado con ancho máximo de 1200 px y 16 px de margen lateral en móvil.
- Puntos de quiebre: 576, 768, 992 y 1200 px. Diseñar primero para móvil.

## 4. Componentes

**Encabezado.** Fondo blanco. A la izquierda, logo de la carrera y logo del campus a color. A la derecha, menú en texto gris (`--isc-texto`) y un botón azul destacado "Iniciar sesión". En móvil, menú hamburguesa.

**Banda de título.** Fondo `--isc-azul-titulo`, título en mayúsculas amarillo, logo del campus en blanco, y una línea amarilla de 4 px en el borde inferior.

**Barra secundaria.** Fondo gris claro con submenús desplegables marcados con "+".

**Bienvenida.** Texto centrado, un botón principal azul y uno secundario amarillo.

**Botones.**

| Tipo | Fondo | Texto | Uso |
|---|---|---|---|
| Principal | `--isc-azul` | blanco | Guardar, enviar, iniciar sesión |
| Secundario | `--isc-amarillo` | `--isc-azul-oscuro` | Acciones alternas, "Ver más" |
| Borde | transparente, borde `--isc-azul` | `--isc-azul` | Cancelar |
| Peligro | `--isc-error` | blanco | Enviar a la papelera |

Todos con radio de 6 px, 600 de peso y foco visible (`outline: 3px solid var(--isc-amarillo)`).

**Bloques de color.** Mitades de ancho alternando azul, azul oscuro y turquesa, con texto blanco.

**Tarjetas.** Fondo blanco, sombra suave (`--isc-sombra`), radio de 6 px. Las del tablón de avisos llevan una etiqueta amarilla en forma de píldora con la categoría o la fecha.

**Tarjeta de Maestro.** Foto circular, tratamiento y nombre corto en negrita, nombre completo debajo, etiqueta "Docente de planta" (azul) o "Colaborador externo" (turquesa), y hasta 3 áreas como píldoras.

**Tablero de clases aperturadas.** Tabla con encabezado `--isc-azul-oscuro` y filas alternas `--isc-gris-fondo`. Columnas: código, asignatura, sección, docente, días, hora, laboratorio o aula. Filtros por periodo y búsqueda por asignatura o docente. En móvil, cada fila pasa a tarjeta.

**Estados de una propuesta.** Etiquetas tipo píldora:

| Estado | Fondo | Texto |
|---|---|---|
| Borrador | `#E0E0E0` | `#444444` |
| Enviada | `--isc-azul` | blanco |
| Aprobada | `--isc-exito` | blanco |
| Devuelta | `--isc-amarillo` | `--isc-azul-oscuro` |

**Choques y advertencias.** Error en rojo con ícono y texto que diga qué choca ("LAB IS: ISC-204 y ISC-422 a las 09:00 los lunes"). Advertencia en amarillo. Nunca depender solo del color: siempre texto.

**Dato de ejemplo.** Todo registro con `es_demo = true` muestra una píldora gris "Dato de ejemplo".

**Pie de página.** Fondo `--isc-azul-pie`. Contiene: nombre de la carrera, logo del campus en blanco, logo de la carrera sobre círculo blanco, enlaces rápidos, "© 2026 UNAH. Todos los derechos reservados." y, en amarillo, "Desarrollado por Ssamir Núñez, estudiante de ISC".

**Franja decorativa (opcional).** Patrón geométrico propio con la paleta (por ejemplo, triángulos o líneas diagonales en azul, turquesa y amarillo).

## 5. Logos

| Logo | Dónde va |
|---|---|
| Logo de la carrera ISC (círculo azul con borde dorado) | Encabezado (principal) y pie sobre círculo blanco |
| Logo horizontal del campus Choluteca, a color | Encabezado |
| Logo horizontal del campus Choluteca, blanco | Banda de título y pie |
| Escudo de la UNAH | Pie, sobre círculo blanco (opcional) |

Archivos en `frontend/public/img/logos/` con nombres en minúsculas: `isc.png`, `campus-color.png`, `campus-blanco.png`, `escudo-unah.png`. Exportar el logo del campus (2754 × 901) a unos 600 px de ancho para la web y usar `width`/`height` en la etiqueta para evitar saltos de diseño.

## 6. Qué no usar

- Los sellos de ranking y acreditación de la UNAH.
- La franja ilustrada con el busto (arte oficial de la UNAH).
- Logos estirados, recoloreados o con sombras.

## 7. Accesibilidad mínima

- Todas las imágenes con `alt` (los logos: "Logo de la carrera ISC", etc.; las fotos: nombre del docente).
- Formularios con `<label>` visible y mensajes de error junto al campo.
- Navegable con teclado y foco visible.
- Tablas con `<th scope="col">`.
