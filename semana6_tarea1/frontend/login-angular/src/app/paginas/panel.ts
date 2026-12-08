import { Component, signal } from '@angular/core';
import { Router } from '@angular/router';
import { AutenticacionService } from '../seguridad/autenticacion.service';
@Component({ selector: 'app-panel', standalone: true, template: `<section class="tarjeta panel"><div class="eyebrow">ACCESO AUTORIZADO</div><h1>Bienvenido, {{ auth.usuario() }}</h1><p>Has iniciado sesión correctamente.</p><div class="detalle"><strong>Nombre guardado en LocalStorage:</strong><span>{{ auth.usuario() }}</span></div><button [disabled]="ocupado()" (click)="cerrar()">{{ ocupado() ? 'Saliendo...' : 'Cerrar sesión' }}</button></section>` })
export class Panel {
  readonly ocupado = signal(false);
  constructor(public auth: AutenticacionService, private router: Router) {}
  cerrar(): void {
    this.ocupado.set(true);
    this.auth.salir().subscribe({
      next: () => this.router.navigateByUrl('/ingresar'),
      error: () => { this.auth.limpiarNombre(); this.router.navigateByUrl('/ingresar'); }
    });
  }
}
