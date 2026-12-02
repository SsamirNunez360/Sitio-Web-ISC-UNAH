import { Component } from '@angular/core';
import { RouterLink } from '@angular/router';

interface Acceso {
  ruta: string;
  titulo: string;
  texto: string;
}

@Component({
  selector: 'app-inicio',
  imports: [RouterLink],
  templateUrl: './inicio.component.html',
  styleUrl: './inicio.component.scss',
})
export class InicioComponent {
  protected readonly accesos: Acceso[] = [
    { ruta: '/plan-de-estudio', titulo: 'Plan de estudio', texto: 'Las 53 asignaturas, sus requisitos y el flujograma interactivo.' },
    { ruta: '/maestros', titulo: 'Maestros', texto: 'Conozca a los docentes, sus títulos y las clases que imparten.' },
    { ruta: '/actividades', titulo: 'Actividades', texto: 'Ferias, giras, semanas de la carrera y proyectos de los estudiantes.' },
    { ruta: '/clases-aperturadas', titulo: 'Clases aperturadas', texto: 'Secciones, horarios y laboratorios del periodo.' },
  ];
}
