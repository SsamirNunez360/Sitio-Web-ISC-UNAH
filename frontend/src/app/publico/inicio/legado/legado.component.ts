import { Component } from '@angular/core';

interface Etapa {
  clase: string;
  titulo: string;
  texto: string;
}

/** Homenaje a las generaciones de Ingeniería en Sistemas y a quienes vivieron el cambio de nombre. */
@Component({
  selector: 'app-legado',
  templateUrl: './legado.component.html',
  styleUrl: './legado.component.scss',
})
export class LegadoComponent {
  protected readonly etapas: Etapa[] = [
    {
      clase: 'antes',
      titulo: 'Nuestros graduados',
      texto:
        'A cada Ingeniero en Sistemas que se graduó con este nombre: su esfuerzo abrió el camino y dio prestigio a la carrera en la zona sur.',
    },
    {
      clase: 'puente',
      titulo: 'Quienes vivimos el cambio',
      texto:
        'A quienes ingresamos a Ingeniería en Sistemas y continuamos como Ingeniería en Sistemas Computacionales: somos el puente entre ambas etapas.',
    },
    {
      clase: 'ahora',
      titulo: 'Las nuevas generaciones',
      texto: 'A quienes comienzan hoy: reciben un nombre nuevo y una historia que los respalda.',
    },
  ];
}
