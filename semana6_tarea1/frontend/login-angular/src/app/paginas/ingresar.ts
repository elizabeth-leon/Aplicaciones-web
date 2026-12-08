import { Component, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { HttpErrorResponse } from '@angular/common/http';
import { Router } from '@angular/router';
import { AutenticacionService } from '../seguridad/autenticacion.service';

@Component({ selector: 'app-ingresar', standalone: true, imports: [CommonModule, ReactiveFormsModule], templateUrl: './ingresar.html' })
export class Ingresar {
  readonly ocupado = signal(false);
  readonly mensaje = signal('');
  formulario;

  constructor(private fb: FormBuilder, private auth: AutenticacionService, private router: Router) {
    this.formulario = this.fb.nonNullable.group({
      usuario: ['', [Validators.required, Validators.minLength(3)]],
      contrasena: ['', [Validators.required, Validators.minLength(6)]]
    });
  }

  guardar(): void {
    this.mensaje.set('');
    this.formulario.markAllAsTouched();
    if (this.formulario.invalid || this.ocupado()) return;

    this.ocupado.set(true);
    const { usuario, contrasena } = this.formulario.getRawValue();
    this.auth.ingresar(usuario, contrasena).subscribe({
      next: () => {
        this.ocupado.set(false);
        this.router.navigateByUrl('/panel');
      },
      error: (e: HttpErrorResponse) => {
        this.ocupado.set(false);
        this.mensaje.set(e.status === 401
          ? 'Usuario o contraseña incorrectos.'
          : e.status === 429
          ? 'Demasiados intentos. Intenta más tarde.'
          : e.status === 0
          ? 'No se pudo conectar con el servidor .NET.'
          : e.error?.mensaje || 'No se pudo iniciar sesión.');
      }
    });
  }
}
