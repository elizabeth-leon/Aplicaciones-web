import { Component } from '@angular/core';
import { RouterOutlet, RouterLink } from '@angular/router';
@Component({ selector: 'app-root', standalone: true, imports: [RouterOutlet, RouterLink], template: `<header class="barra"><a routerLink="/" class="marca">Acceso de Usuarios</a><span>Angular + ASP.NET Core</span></header><main><router-outlet /></main>` })
export class App {}
