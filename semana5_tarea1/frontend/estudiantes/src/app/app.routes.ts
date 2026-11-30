import { Routes } from '@angular/router';
import { Estudiantes } from './views/estudiantes/estudiantes';
import { NuevoEstudiante } from './views/estudiantes/nuevo-estudiante/nuevo-estudiante';

export const routes: Routes = [
  { path: '', component: Estudiantes, pathMatch: 'full' },
  { path: 'nuevo-estudiante', component: NuevoEstudiante },
  { path: 'editar-estudiante/:id', component: NuevoEstudiante },
  { path: '**', redirectTo: '' }
];
