import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import { EstudianteServicio } from '../../../services/estudiante';
import { IEstudiante } from '../../../interfases/iestudiante';

@Component({
  selector: 'app-nuevo-estudiante',
  imports: [ReactiveFormsModule, RouterLink],
  templateUrl: './nuevo-estudiante.html',
  styleUrl: './nuevo-estudiante.css'
})
export class NuevoEstudiante implements OnInit {
  frmEstudiantes: FormGroup;
  id = 0;
  guardando = false;
  error = '';

  constructor(
    private fb: FormBuilder,
    private servicio: EstudianteServicio,
    private router: Router,
    private rutaActiva: ActivatedRoute,
    private cdr: ChangeDetectorRef
  ) {
    this.frmEstudiantes = this.fb.group({
      nombres: ['', [Validators.required, Validators.maxLength(100)]],
      apellidos: ['', [Validators.required, Validators.maxLength(100)]],
      cedula: ['', [Validators.required, Validators.pattern(/^[0-9]{10}$/)]],
      correo: ['', [Validators.required, Validators.email, Validators.maxLength(150)]],
      carrera: ['', [Validators.required, Validators.maxLength(100)]],
      semestre: [1, [Validators.required, Validators.min(1), Validators.max(12)]]
    });
  }

  ngOnInit(): void {
    this.id = Number(this.rutaActiva.snapshot.paramMap.get('id'));
    if (this.id <= 0) return;
    this.servicio.uno(this.id).subscribe({
      next: (estudiante) => {
        if (estudiante) this.frmEstudiantes.patchValue(estudiante);
        else this.error = 'No se encontró el estudiante solicitado.';
        this.cdr.detectChanges();
      },
      error: () => { this.error = 'No se pudo cargar la información del estudiante.'; this.cdr.detectChanges(); }
    });
  }

  grabar(): void {
    if (this.frmEstudiantes.invalid) {
      this.frmEstudiantes.markAllAsTouched();
      return;
    }
    if (this.guardando) return;
    this.guardando = true;
    this.error = '';
    const estudiante: IEstudiante = { ...this.frmEstudiantes.value };
    if (this.id > 0) estudiante.id = this.id;
    const operacion = this.id > 0 ? this.servicio.editar(estudiante) : this.servicio.insertar(estudiante);
    operacion.subscribe({
      next: (respuesta) => {
        this.guardando = false;
        if (respuesta.estado) {
          this.router.navigate(['/']);
        } else {
          this.error = respuesta.mensaje || 'No se pudo guardar el estudiante.';
          this.cdr.detectChanges();
        }
      },
      error: (err) => {
        this.guardando = false;
        this.error = err.error?.mensaje || 'Ocurrió un error al guardar el estudiante.';
        this.cdr.detectChanges();
      }
    });
  }

  invalido(campo: string): boolean {
    const control = this.frmEstudiantes.get(campo);
    return !!(control?.invalid && control?.touched);
  }
}
