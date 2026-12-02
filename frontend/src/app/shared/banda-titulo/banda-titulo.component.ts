import { Component, input } from '@angular/core';

/** Banda azul con el título de la página en mayúsculas y amarillo (guía de estilo). */
@Component({
  selector: 'app-banda-titulo',
  template: `
    <section class="banda">
      <div class="contenedor">
        <h1 class="banda__titulo">{{ titulo() }}</h1>
        @if (subtitulo()) {
          <p class="banda__subtitulo">{{ subtitulo() }}</p>
        }
      </div>
    </section>
  `,
  styles: `
    .banda { background: var(--isc-azul-titulo); padding: 2.5rem 0; border-bottom: 4px solid var(--isc-amarillo); }
    .banda__titulo { color: var(--isc-amarillo); text-transform: uppercase; font-size: 2.25rem; margin: 0; letter-spacing: 0.02em; }
    .banda__subtitulo { color: #fff; margin: 0.5rem 0 0; max-width: 60ch; }
    @media (max-width: 576px) { .banda__titulo { font-size: 1.6rem; } }
  `,
})
export class BandaTituloComponent {
  readonly titulo = input.required<string>();
  readonly subtitulo = input<string>('');
}
