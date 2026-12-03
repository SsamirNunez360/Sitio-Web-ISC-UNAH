<?php

namespace Database\Seeders;

use App\Models\Noticia;
use Illuminate\Database\Seeder;

/**
 * Carga noticias reales de la carrera (database/data/noticias.csv, tomadas de las
 * publicaciones oficiales). El contenido inicial es el resumen; se amplía desde el panel.
 */
class NoticiaSeeder extends Seeder
{
    public function run(): void
    {
        $actor = UserSeeder::actor();

        foreach (LectorCsv::filas(database_path('data/noticias.csv')) as $fila) {
            Noticia::updateOrCreate(['slug' => $fila['slug']], [
                'titulo' => $fila['titulo'],
                'categoria' => $fila['categoria'],
                'resumen' => mb_substr($fila['resumen'], 0, 300),
                'contenido' => $fila['resumen'],
                'publicado_en' => $fila['fecha'].' 08:00:00',
                'created_by' => $actor,
            ]);
        }
    }
}
