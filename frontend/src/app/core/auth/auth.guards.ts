import { inject } from '@angular/core';
import { CanActivateFn, Router } from '@angular/router';
import { NombreRol } from '../models/usuario';
import { AuthService } from './auth.service';

/** Solo usuarios con sesión. Si no, al login y luego de vuelta a donde iba. */
export const authGuard: CanActivateFn = (_route, state) => {
  const auth = inject(AuthService);
  return auth.autenticado()
    ? true
    : inject(Router).createUrlTree(['/login'], { queryParams: { volver: state.url } });
};

/** Solo invitados: quien ya inició sesión va directo al panel. */
export const invitadoGuard: CanActivateFn = () =>
  inject(AuthService).autenticado() ? inject(Router).createUrlTree(['/panel']) : true;

/** Solo ciertos roles. Uso: canActivate: [authGuard, rolGuard('admin')] */
export const rolGuard =
  (...roles: NombreRol[]): CanActivateFn =>
  () =>
    inject(AuthService).tieneRol(...roles) ? true : inject(Router).createUrlTree(['/panel']);
