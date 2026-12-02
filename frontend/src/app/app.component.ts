import { Component } from '@angular/core';
import { RouterOutlet } from '@angular/router';
import { EncabezadoComponent } from './shared/layout/encabezado/encabezado.component';
import { PieComponent } from './shared/layout/pie/pie.component';

@Component({
  selector: 'app-root',
  imports: [RouterOutlet, EncabezadoComponent, PieComponent],
  template: `
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    <app-encabezado />
    <main id="contenido" class="principal">
      <router-outlet />
    </main>
    <app-pie />
  `,
  styleUrl: './app.component.scss',
})
export class AppComponent {}
