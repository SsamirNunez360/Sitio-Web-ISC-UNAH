export interface Enlace {
  ruta: string;
  texto: string;
}

/** Menú principal del sitio público (encabezado y pie de página). */
export const ENLACES_PUBLICOS: Enlace[] = [
  { ruta: '/', texto: 'Inicio' },
  { ruta: '/la-carrera', texto: 'La carrera' },
  { ruta: '/plan-de-estudio', texto: 'Plan de estudio' },
  { ruta: '/maestros', texto: 'Maestros' },
  { ruta: '/actividades', texto: 'Actividades' },
  { ruta: '/noticias', texto: 'Noticias' },
  { ruta: '/clases-aperturadas', texto: 'Clases aperturadas' },
];
