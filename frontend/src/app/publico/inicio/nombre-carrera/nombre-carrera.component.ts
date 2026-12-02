import { Component, OnDestroy, signal } from '@angular/core';

type Fase = 'antes' | 'ahora';

/**
 * Presenta el cambio de nombre de la carrera (I PAC 2026):
 * "Ingeniería en Sistemas" → "Ingeniería en Sistemas Computacionales".
 * Al cargar se anima con CSS; el HTML del servidor ya trae el nombre completo (bueno para SEO).
 * Al hacer clic en el logo, regresa suavemente al nombre anterior, se queda unos segundos (para recordarlo) y vuelve a avanzar.
 */
@Component({
  selector: 'app-nombre-carrera',
  templateUrl: './nombre-carrera.component.html',
  styleUrl: './nombre-carrera.component.scss',
})
export class NombreCarreraComponent implements OnDestroy {
  protected readonly fase = signal<Fase>('ahora');
  protected readonly repeticion = signal(false);
  private ocupado = false;
  private temporizadores: ReturnType<typeof setTimeout>[] = [];

  repetir(): void {
    if (this.ocupado) return;
    this.ocupado = true;
    this.repeticion.set(true);
    this.fase.set('antes');
    this.temporizadores = [
      setTimeout(() => this.fase.set('ahora'), 5000),
      setTimeout(() => (this.ocupado = false), 7500),
    ];
  }

  ngOnDestroy(): void {
    this.temporizadores.forEach(clearTimeout);
  }
}
