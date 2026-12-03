<?php

/*
| Tipos de registro que aparecen en la papelera.
| Cada módulo agrega aquí sus modelos con borrado lógico.
|   'tipo' => [modelo, campo que se muestra como título, nombre en plural]
*/

return [
    'usuarios' => [App\Models\User::class, 'username', 'Usuarios'],
    'areas' => [App\Models\Area::class, 'nombre', 'Áreas'],
    'asignaturas' => [App\Models\Asignatura::class, 'nombre', 'Asignaturas'],
    'docentes' => [App\Models\Docente::class, 'nombre_completo', 'Docentes'],
    'noticias' => [App\Models\Noticia::class, 'titulo', 'Noticias'],
];
