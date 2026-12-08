import { HttpInterceptorFn } from '@angular/common/http';
// La cookie de sesión HttpOnly se envía automáticamente al backend.
export const credencialesInterceptor: HttpInterceptorFn = (req, next) => next(req.clone({ withCredentials: true }));
