<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            Role::ADMIN => 'Administrador del sitio: usuarios, papelera y bitácora',
            Role::JEFE => 'Jefe de departamento: aprueba la propuesta de secciones y publica el horario',
            Role::COORDINADOR => 'Coordinador: registra la demanda y arma la propuesta de secciones',
            Role::DIRECTIVA => 'Directiva: alumno del periodo, mejor alumno de cada clase y alumno del mes',
            Role::DOCENTE => 'Docente: propone cambios a su perfil y evalúa para el alumno del mes',
            Role::EDITOR => 'Editor: noticias, eventos y galería de actividades',
        ];

        foreach ($roles as $nombre => $descripcion) {
            Role::updateOrCreate(['nombre' => $nombre], ['descripcion' => $descripcion]);
        }
    }
}
