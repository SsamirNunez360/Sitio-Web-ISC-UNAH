import { RenderMode, ServerRoute } from '@angular/ssr';

/**
 * Sitio público: se renderiza en el servidor (SSR) para que Google lea el contenido.
 * Login y panel: solo en el navegador, porque dependen de la sesión guardada ahí.
 */
export const serverRoutes: ServerRoute[] = [
  { path: 'login', renderMode: RenderMode.Client },
  { path: 'panel', renderMode: RenderMode.Client },
  { path: 'panel/**', renderMode: RenderMode.Client },
  { path: '**', renderMode: RenderMode.Server },
];
