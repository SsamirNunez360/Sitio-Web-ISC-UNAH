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

    // Menú del panel: nombre de ruta => texto y roles que lo ven.
    'modulos' => [
        'panel.inicio' => ['texto' => 'Inicio', 'roles' => ['admin', 'jefe_departamento', 'coordinador', 'directiva', 'docente', 'editor']],
        'panel.asignaturas.index' => ['texto' => 'Asignaturas', 'roles' => ['admin']],
        'panel.docentes.index' => ['texto' => 'Docentes', 'roles' => ['admin']],
        'panel.noticias.index' => ['texto' => 'Noticias', 'roles' => ['admin', 'editor']],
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
