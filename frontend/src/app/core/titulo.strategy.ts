import { Injectable, inject } from '@angular/core';
import { Title } from '@angular/platform-browser';
import { RouterStateSnapshot, TitleStrategy } from '@angular/router';

const SITIO = 'Ingeniería en Sistemas Computacionales | UNAH Campus Choluteca';

/** Título de cada página: "Página | Ingeniería en Sistemas Computacionales | UNAH Campus Choluteca". */
@Injectable({ providedIn: 'root' })
export class TituloStrategy extends TitleStrategy {
  private readonly title = inject(Title);

  override updateTitle(snapshot: RouterStateSnapshot): void {
    const pagina = this.buildTitle(snapshot);
    this.title.setTitle(pagina ? `${pagina} | ${SITIO}` : SITIO);
  }
}
