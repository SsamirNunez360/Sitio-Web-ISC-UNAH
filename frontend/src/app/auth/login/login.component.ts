import { HttpErrorResponse } from '@angular/common/http';
import { Component, inject, input, signal } from '@angular/core';
import { NonNullableFormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { Router } from '@angular/router';
import { AuthService } from '../../core/auth/auth.service';

@Component({
  selector: 'app-login',
  imports: [ReactiveFormsModule],
  templateUrl: './login.component.html',
  styleUrl: './login.component.scss',
})
export class LoginComponent {
  private readonly auth = inject(AuthService);
  private readonly router = inject(Router);

  /** Query params: ?volver=/panel/... y ?motivo=vencida */
  readonly volver = input<string>('/panel');
  readonly motivo = input<string>('');

  protected readonly enviando = signal(false);
  protected readonly error = signal('');
  protected readonly erroresCampo = signal<Record<string, string>>({});

  protected readonly formulario = inject(NonNullableFormBuilder).group({
    login: ['', [Validators.required, Validators.maxLength(255)]],
    password: ['', [Validators.required]],
  });

  enviar(): void {
    if (this.formulario.invalid) {
      this.formulario.markAllAsTouched();
      return;
    }

    const { login, password } = this.formulario.getRawValue();
    this.enviando.set(true);
    this.error.set('');
    this.erroresCampo.set({});

    this.auth.login(login.trim(), password).subscribe({
      next: () => this.router.navigateByUrl(this.volver() || '/panel'),
      error: (e: HttpErrorResponse) => {
        this.enviando.set(false);
        this.mostrarError(e);
      },
    });
  }

  invalido(campo: 'login' | 'password'): boolean {
    const control = this.formulario.controls[campo];
    return (control.invalid && control.touched) || !!this.erroresCampo()[campo];
  }

  private mostrarError(e: HttpErrorResponse): void {
    if (e.status === 422 && e.error?.errors) {
      const campos: Record<string, string> = {};
      for (const [campo, mensajes] of Object.entries(e.error.errors as Record<string, string[]>)) {
        campos[campo] = mensajes[0];
      }
      this.erroresCampo.set(campos);
      return;
    }
    this.error.set(
      e.status === 0
        ? 'No se pudo conectar con el servidor. Intente de nuevo.'
        : (e.error?.message ?? 'Ocurrió un error inesperado.'),
    );
  }
}
