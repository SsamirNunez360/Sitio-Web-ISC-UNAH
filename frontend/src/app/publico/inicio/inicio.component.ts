import { Component } from '@angular/core';
import { RouterLink } from '@angular/router';
import { LegadoComponent } from './legado/legado.component';
import { NombreCarreraComponent } from './nombre-carrera/nombre-carrera.component';

interface Acceso {
  ruta: string;
  titulo: string;
  texto: string;
}

@Component({
  selector: 'app-inicio',
  imports: [RouterLink, NombreCarreraComponent, LegadoComponent],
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
