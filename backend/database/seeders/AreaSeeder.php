<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

/**
 * Carga las 8 áreas oficiales desde database/data/areas.csv.
 */
class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $actor = UserSeeder::actor();

        foreach (LectorCsv::filas(database_path('data/areas.csv')) as $fila) {
            Area::updateOrCreate(['slug' => $fila['slug']], [
                'nombre' => $fila['nombre'],
                'color' => $fila['color'],
                'descripcion' => $fila['descripcion'] ?: null,
                'orden' => (int) $fila['orden'],
                'created_by' => $actor,
            ]);
        }
    }
}
