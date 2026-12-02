<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Asignatura;
use Illuminate\Database\Seeder;

/**
 * Carga las 53 asignaturas del plan 2026 (más la práctica profesional)
 * desde database/data/plan_estudio_isc_2026.csv y después sus requisitos.
 * El seeder corre sin eventos de modelo, así que created_by se asigna aquí (admin).
 */
class AsignaturaSeeder extends Seeder
{
    private const AREAS_CON_LABORATORIO = ['ingenieria-software', 'teoria-computacion', 'administracion-informacion', 'infraestructura-ti'];

    public function run(): void
    {
        $filas = LectorCsv::filas(database_path('data/plan_estudio_isc_2026.csv'));
        $areas = Area::pluck('id', 'slug');
        $porCodigo = [];
        $actor = UserSeeder::actor();

        foreach ($filas as $fila) {
            $clave = $fila['codigo'] !== '' ? ['codigo' => $fila['codigo']] : ['nombre' => $fila['nombre'], 'codigo' => null];

            $asignatura = Asignatura::updateOrCreate($clave, [
                'area_id' => $areas[$fila['area']],
                'nombre' => $fila['nombre'],
                'uv' => (int) $fila['uv'],
                'anio' => (int) $fila['anio'],
                'periodo' => (int) $fila['periodo'],
                'columna' => (int) $fila['columna'] ?: null,
                'tipo' => $fila['tipo'],
                'created_by' => $actor,
                'es_laboratorio' => $fila['tipo'] === 'carrera' && in_array($fila['area'], self::AREAS_CON_LABORATORIO, true),
            ]);

            if ($fila['codigo'] !== '') {
                $porCodigo[$fila['codigo']] = $asignatura;
            }
        }

        foreach ($filas as $fila) {
            $requisitos = array_filter(explode(';', $fila['requisitos']), fn ($c) => isset($porCodigo[$c]));

            if ($fila['codigo'] !== '' && $requisitos) {
                $ids = array_map(fn ($c) => $porCodigo[$c]->id, $requisitos);
                $porCodigo[$fila['codigo']]->requisitos()->sync($ids);
            }
        }
    }
}
