import { HttpClient } from '@angular/common/http';
import { Injectable, PLATFORM_ID, computed, inject, signal } from '@angular/core';
import { isPlatformBrowser } from '@angular/common';
import { Observable, catchError, map, of, tap } from 'rxjs';
import { environment } from '../../../environments/environment';
import { NombreRol, RespuestaLogin, Usuario } from '../models/usuario';

const CLAVE = 'isc_sesion';

interface SesionGuardada {
  token: string;
  expiraEn: string;
  usuario: Usuario;
}

/**
 * Sesión con token de Sanctum. Se guarda en sessionStorage (se borra al
 * cerrar el navegador) y solo en el navegador: en el servidor (SSR) no hay sesión.
 */
@Injectable({ providedIn: 'root' })
export class AuthService {
  private readonly http = inject(HttpClient);
  private readonly enNavegador = isPlatformBrowser(inject(PLATFORM_ID));
  private readonly sesion = signal<SesionGuardada | null>(this.leer());

  readonly usuario = computed(() => this.sesion()?.usuario ?? null);
  readonly autenticado = computed(() => this.sesion() !== null);
  readonly rol = computed(() => this.usuario()?.rol?.nombre ?? null);

  get token(): string | null {
    return this.sesion()?.token ?? null;
  }

  login(login: string, password: string): Observable<Usuario> {
    return this.http.post<RespuestaLogin>(`${environment.apiUrl}/login`, { login, password }).pipe(
      tap((r) => this.guardar({ token: r.token, expiraEn: r.expira_en, usuario: r.usuario })),
      map((r) => r.usuario),
    );
  }

  logout(): Observable<void> {
    return this.http.post(`${environment.apiUrl}/logout`, {}).pipe(
      catchError(() => of(null)),
      tap(() => this.limpiar()),
      map(() => undefined),
    );
  }

  tieneRol(...roles: NombreRol[]): boolean {
    const actual = this.rol();
    return actual !== null && roles.includes(actual);
  }

  limpiar(): void {
    this.sesion.set(null);
    if (this.enNavegador) sessionStorage.removeItem(CLAVE);
  }

  private guardar(sesion: SesionGuardada): void {
    this.sesion.set(sesion);
    if (this.enNavegador) sessionStorage.setItem(CLAVE, JSON.stringify(sesion));
  }

  private leer(): SesionGuardada | null {
    if (!this.enNavegador) return null;
    try {
      const guardada = JSON.parse(sessionStorage.getItem(CLAVE) ?? 'null') as SesionGuardada | null;
      return guardada && new Date(guardada.expiraEn) > new Date() ? guardada : null;
    } catch {
      return null;
    }
  }
}
