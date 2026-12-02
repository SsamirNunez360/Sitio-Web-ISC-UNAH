import { Component } from '@angular/core';
import { RouterLink } from '@angular/router';
import { BandaTituloComponent } from '../../shared/banda-titulo/banda-titulo.component';

@Component({
  selector: 'app-no-encontrada',
  imports: [BandaTituloComponent, RouterLink],
  template: `
    <app-banda-titulo titulo="Página no encontrada" />
    <section class="seccion">
      <div class="contenedor tarjeta" style="max-width: 640px; text-align: center">
        <h2>Error 404</h2>
        <p>La página que busca no existe o cambió de dirección.</p>
        <a routerLink="/" class="btn btn--primario">Ir al inicio</a>
      </div>
    </section>
  `,
})
export class NoEncontradaComponent {}
