import { Component, inject, signal } from '@angular/core';
import { Router, RouterLink, RouterLinkActive } from '@angular/router';
import { AuthService } from '../../../core/auth/auth.service';
import { ENLACES_PUBLICOS } from '../../../core/navegacion';

@Component({
  selector: 'app-encabezado',
  imports: [RouterLink, RouterLinkActive],
  templateUrl: './encabezado.component.html',
  styleUrl: './encabezado.component.scss',
})
export class EncabezadoComponent {
  protected readonly auth = inject(AuthService);
  private readonly router = inject(Router);
  protected readonly enlaces = ENLACES_PUBLICOS;
  protected readonly menuAbierto = signal(false);

  alternarMenu(): void {
    this.menuAbierto.update((abierto) => !abierto);
  }

  cerrarMenu(): void {
    this.menuAbierto.set(false);
  }

  salir(): void {
    this.auth.logout().subscribe(() => this.router.navigate(['/']));
  }
}
