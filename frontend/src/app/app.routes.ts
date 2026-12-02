import { Routes } from '@angular/router';
import { authGuard, invitadoGuard } from './core/auth/auth.guards';

const pendiente = () => import('./publico/pendiente/pendiente.component').then((m) => m.PendienteComponent);

export const routes: Routes = [
  {
    path: '',
    title: 'Inicio',
    loadComponent: () => import('./publico/inicio/inicio.component').then((m) => m.InicioComponent),
  },
  { path: 'la-carrera', title: 'La carrera', data: { seccion: 'La carrera' }, loadComponent: pendiente },
  { path: 'plan-de-estudio', title: 'Plan de estudio', data: { seccion: 'Plan de estudio' }, loadComponent: pendiente },
  { path: 'maestros', title: 'Maestros', data: { seccion: 'Maestros' }, loadComponent: pendiente },
  { path: 'actividades', title: 'Actividades', data: { seccion: 'Actividades' }, loadComponent: pendiente },
  { path: 'noticias', title: 'Noticias', data: { seccion: 'Noticias' }, loadComponent: pendiente },
  {
    path: 'clases-aperturadas',
    title: 'Clases aperturadas',
    data: { seccion: 'Clases aperturadas' },
    loadComponent: pendiente,
  },
  {
    path: 'login',
    title: 'Iniciar sesión',
    canActivate: [invitadoGuard],
    loadComponent: () => import('./auth/login/login.component').then((m) => m.LoginComponent),
  },
  {
    path: 'panel',
    title: 'Panel',
    canActivate: [authGuard],
    loadComponent: () => import('./panel/panel-inicio/panel-inicio.component').then((m) => m.PanelInicioComponent),
  },
  {
    path: '**',
    title: 'Página no encontrada',
    loadComponent: () => import('./publico/no-encontrada/no-encontrada.component').then((m) => m.NoEncontradaComponent),
  },
];
