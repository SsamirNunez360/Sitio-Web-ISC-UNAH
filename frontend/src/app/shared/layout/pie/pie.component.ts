import { Component } from '@angular/core';
import { RouterLink } from '@angular/router';
import { ENLACES_PUBLICOS } from '../../../core/navegacion';

@Component({
  selector: 'app-pie',
  imports: [RouterLink],
  templateUrl: './pie.component.html',
  styleUrl: './pie.component.scss',
})
export class PieComponent {
  protected readonly enlaces = ENLACES_PUBLICOS;
  protected readonly anio = new Date().getFullYear();
}
