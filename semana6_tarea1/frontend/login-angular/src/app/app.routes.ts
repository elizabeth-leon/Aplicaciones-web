import { Routes } from '@angular/router';
import { iniciarSesionGuard } from './seguridad/sesion.guard';
import { Ingresar } from './paginas/ingresar';
import { Panel } from './paginas/panel';
export const routes: Routes = [
  { path: 'ingresar', component: Ingresar },
  { path: 'panel', component: Panel, canActivate: [iniciarSesionGuard] },
  { path: '', pathMatch: 'full', redirectTo: 'panel' },
  { path: '**', redirectTo: 'ingresar' }
];
