import { Component, computed, inject } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../../core/auth/auth.service';
import { BandaTituloComponent } from '../../shared/banda-titulo/banda-titulo.component';

const NOMBRES_ROL: Record<string, string> = {
  admin: 'Administrador del sitio',
  jefe_departamento: 'Jefe de departamento',
  coordinador: 'Coordinador',
  directiva: 'Directiva',
  docente: 'Docente',
  editor: 'Editor de contenido',
};

/** Inicio del panel administrativo. Los módulos se agregan en los siguientes commits. */
@Component({
  selector: 'app-panel-inicio',
  imports: [BandaTituloComponent],
  template: `
    <app-banda-titulo titulo="Panel administrativo" [subtitulo]="'Bienvenido, ' + (auth.usuario()?.name ?? '')" />
    <section class="seccion">
      <div class="contenedor tarjeta" style="max-width: 720px">
        <h2>Su cuenta</h2>
        <p><strong>Usuario:</strong> {{ auth.usuario()?.username }}</p>
        <p><strong>Correo:</strong> {{ auth.usuario()?.email }}</p>
        <p><strong>Rol:</strong> <span class="pildora">{{ nombreRol() }}</span></p>
        <button type="button" class="btn btn--borde" (click)="salir()">Cerrar sesión</button>
      </div>
    </section>
  `,
})
export class PanelInicioComponent {
  protected readonly auth = inject(AuthService);
  private readonly router = inject(Router);
  protected readonly nombreRol = computed(() => NOMBRES_ROL[this.auth.rol() ?? ''] ?? '');

  salir(): void {
    this.auth.logout().subscribe(() => this.router.navigate(['/login']));
  }
}
