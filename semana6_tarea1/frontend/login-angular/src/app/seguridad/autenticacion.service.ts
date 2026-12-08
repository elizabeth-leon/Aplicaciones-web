import { Injectable, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable, tap, switchMap, map, catchError, of } from 'rxjs';
export interface Usuario { nombre: string; }
@Injectable({ providedIn: 'root' })
export class AutenticacionService {
  private readonly api = 'http://localhost:5088/api/auth';
  readonly usuario = signal<string | null>(null);
  constructor(private http: HttpClient) {}
  // CSRF: el servidor entrega un token que se envía en la cabecera de POST.
  private csrf(): Observable<string> { return this.http.get<{ token: string }>(`${this.api}/csrf`).pipe(map(r => r.token)); }
  ingresar(usuario: string, contrasena: string): Observable<Usuario> {
    return this.csrf().pipe(switchMap(token => this.http.post<Usuario>(`${this.api}/login`, { usuario, contrasena }, { headers: { 'X-CSRF-TOKEN': token } })), tap(res => this.guardarNombre(res.nombre)));
  }
  comprobar(): Observable<boolean> {
    return this.http.get<Usuario>(`${this.api}/session`).pipe(
      tap(res => this.guardarNombre(res.nombre)), map(() => true),
      catchError(() => { this.limpiarNombre(); return of(false); })
    );
  }
  salir(): Observable<void> {
    return this.csrf().pipe(switchMap(token => this.http.post<void>(`${this.api}/logout`, {}, { headers: { 'X-CSRF-TOKEN': token } })), tap(() => this.limpiarNombre()));
  }
  limpiarNombre(): void { localStorage.removeItem('nombreUsuario'); this.usuario.set(null); }
  private guardarNombre(nombre: string): void { localStorage.setItem('nombreUsuario', nombre); this.usuario.set(nombre); }
}
