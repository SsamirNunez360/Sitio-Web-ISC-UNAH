<?php

/*
 * Datos generales del sitio público: nombre, menú principal y nombres de los roles.
 */
return [
    'nombre' => 'Ingeniería en Sistemas Computacionales',
    'campus' => 'UNAH Campus Choluteca',
    'facebook' => 'https://www.facebook.com/ISUNAHCURLP',

    // Nombre de ruta => texto del menú.
    'enlaces' => [
        'inicio' => 'Inicio',
        'carrera' => 'La carrera',
        'plan' => 'Plan de estudio',
        'maestros' => 'Maestros',
        'actividades' => 'Actividades',
        'noticias' => 'Noticias',
        'clases' => 'Clases aperturadas',
    ],

    'roles' => [
        'admin' => 'Administrador del sitio',
        'jefe_departamento' => 'Jefe de departamento',
        'coordinador' => 'Coordinador',
        'directiva' => 'Directiva',
        'docente' => 'Docente',
        'editor' => 'Editor de contenido',
    ],
];
