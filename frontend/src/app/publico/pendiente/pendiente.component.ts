import { Component, input } from '@angular/core';
import { RouterLink } from '@angular/router';
import { BandaTituloComponent } from '../../shared/banda-titulo/banda-titulo.component';

/** Página provisional para las secciones que se construyen en los siguientes commits. */
@Component({
  selector: 'app-pendiente',
  imports: [BandaTituloComponent, RouterLink],
  template: `
    <app-banda-titulo [titulo]="seccion()" />
    <section class="seccion">
      <div class="contenedor tarjeta pendiente">
        <span class="pildora">En construcción</span>
        <h2>Esta sección estará disponible pronto</h2>
        <p>Estamos preparando el contenido de «{{ seccion() }}».</p>
        <a routerLink="/" class="btn btn--primario">Volver al inicio</a>
      </div>
    </section>
  `,
  styles: `.pendiente { max-width: 640px; text-align: center; } .pendiente h2 { margin-top: 1rem; }`,
})
export class PendienteComponent {
  /** Llega desde data.seccion de la ruta (withComponentInputBinding). */
  readonly seccion = input('Sección');
}
