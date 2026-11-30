import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { RouterLink } from '@angular/router';
import { EstudianteServicio } from '../../services/estudiante';
import { IEstudiante } from '../../interfases/iestudiante';

@Component({
  selector: 'app-estudiantes',
  imports: [RouterLink],
  templateUrl: './estudiantes.html',
  styleUrl: './estudiantes.css'
})
export class Estudiantes implements OnInit {
  listaEstudiantes: IEstudiante[] = [];
  error = '';
  cargando = true;

  constructor(private servicio: EstudianteServicio, private cdr: ChangeDetectorRef) {}

  ngOnInit(): void { this.cargarEstudiantes(); }

  cargarEstudiantes(): void {
    this.cargando = true;
    this.error = '';
    this.servicio.todos().subscribe({
      next: (datos) => {
        this.listaEstudiantes = datos;
        this.cargando = false;
        this.cdr.detectChanges();
      },
      error: () => {
        this.error = 'No se pudieron consultar los estudiantes. Compruebe que Apache y MySQL estén activos.';
        this.cargando = false;
        this.cdr.detectChanges();
      }
    });
  }

  eliminarEstudiante(id: number): void {
    if (!confirm('¿Está seguro de eliminar este estudiante?')) return;
    this.servicio.eliminar(id).subscribe({
      next: (respuesta) => {
        if (respuesta.estado) {
          this.listaEstudiantes = this.listaEstudiantes.filter(e => e.id !== id);
          this.cdr.detectChanges();
        } else { alert(respuesta.mensaje || 'No se pudo eliminar el estudiante.'); }
      },
      error: (err) => alert(err.error?.mensaje || 'Ocurrió un error al eliminar el estudiante.')
    });
  }
}
