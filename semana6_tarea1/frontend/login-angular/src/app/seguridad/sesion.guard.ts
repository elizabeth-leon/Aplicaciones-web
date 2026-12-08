import { inject } from '@angular/core';
import { CanActivateFn, Router } from '@angular/router';
import { map } from 'rxjs';
import { AutenticacionService } from './autenticacion.service';
// No se confía en localStorage: cada acceso consulta la sesión al backend.
export const iniciarSesionGuard: CanActivateFn = () => {
  const auth = inject(AutenticacionService); const router = inject(Router);
  return auth.comprobar().pipe(map(valida => valida ? true : router.createUrlTree(['/ingresar'])));
};
