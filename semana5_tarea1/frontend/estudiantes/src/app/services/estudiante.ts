import { HttpClient } from '@angular/common/http';
import { inject, Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { IEstudiante } from '../interfases/iestudiante';

@Injectable({ providedIn: 'root' })
export class EstudianteServicio {
  // Si cambias el nombre de la carpeta en MAMP, actualiza esta dirección.
  private readonly ruta = 'http://localhost:8888/semana5_tarea1/backend/api.php';
  private readonly http = inject(HttpClient);

  todos(): Observable<IEstudiante[]> {
    return this.http.get<IEstudiante[]>(this.ruta);
  }
  uno(id: number): Observable<IEstudiante> {
    return this.http.get<IEstudiante>(`${this.ruta}?id=${id}`);
  }
  insertar(estudiante: IEstudiante): Observable<{ estado: boolean; mensaje?: string }> {
    return this.http.post<{ estado: boolean; mensaje?: string }>(this.ruta, estudiante);
  }
  editar(estudiante: IEstudiante): Observable<{ estado: boolean; mensaje?: string }> {
    return this.http.put<{ estado: boolean; mensaje?: string }>(`${this.ruta}?id=${estudiante.id}`, estudiante);
  }
  eliminar(id: number): Observable<{ estado: boolean; mensaje?: string }> {
    return this.http.delete<{ estado: boolean; mensaje?: string }>(`${this.ruta}?id=${id}`);
  }
}
