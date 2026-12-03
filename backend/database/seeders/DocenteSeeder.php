<?php

namespace Database\Seeders;

use App\Models\Asignatura;
use App\Models\Docente;
use Illuminate\Database\Seeder;

/**
 * Carga los docentes de la carrera (database/data/docentes.csv) y las asignaturas
 * que cada uno puede impartir (database/data/asignatura_docente.csv).
 * Datos reales: correo, título y trayectoria se completan desde el panel.
 */
class DocenteSeeder extends Seeder
{
    public function run(): void
    {
        $actor = UserSeeder::actor();
        $docentes = [];

        foreach (LectorCsv::filas(database_path('data/docentes.csv')) as $fila) {
            $docentes[$fila['nombre_completo']] = Docente::updateOrCreate(
                ['nombre_completo' => $fila['nombre_completo']],
                [
                    'nombre_corto' => $fila['nombre_corto'],
                    'tratamiento' => $fila['tratamiento'],
                    'tipo' => $fila['tipo'],
                    'grado' => $fila['grado'] ?: null,
                    'created_by' => $actor,
                ],
            );
        }

        $asignaturas = Asignatura::whereNotNull('codigo')->pluck('id', 'codigo');
        $porDocente = [];

        foreach (LectorCsv::filas(database_path('data/asignatura_docente.csv')) as $fila) {
            if (isset($docentes[$fila['docente']], $asignaturas[$fila['codigo']])) {
                $porDocente[$fila['docente']][] = $asignaturas[$fila['codigo']];
            }
        }

        foreach ($porDocente as $nombre => $ids) {
            $docentes[$nombre]->asignaturas()->sync(array_unique($ids));
        }
    }
}
