<?php
declare(strict_types=1);

return [
    [
        'id' => 'sedenaPhotos',
        'header_id' => 'sedena-gallery-title',
        'icon' => 'bi-broadcast-pin',
        'title' => 'Fotografías del proyecto en SEDENA',
        'summary_prefix' => 'Instalación y recorrido en sitio',
        'intro' => 'Selecciona una foto para ampliarla. Los rostros visibles están difuminados por privacidad.',
        'layout' => 'landscape',
        'image_directory' => 'assets/img/sedena',
        'photos' => [
            [
                'id' => 'antena-satelital', 'file' => 'antena-satelital', 'width' => 960, 'height' => 720,
                'title' => 'Antena satelital', 'description' => 'Vista cercana del montaje en azotea.',
                'alt' => 'Antena parabólica con su soporte sobre la azotea.',
            ],
            [
                'id' => 'vista-azotea', 'file' => 'vista-azotea', 'width' => 960, 'height' => 720,
                'title' => 'Vista de la azotea', 'description' => 'La antena en el área de instalación.',
                'alt' => 'Vista amplia de la azotea con la antena satelital instalada.',
            ],
            [
                'id' => 'gabinete-red', 'file' => 'gabinete-red', 'width' => 960, 'height' => 432,
                'title' => 'Gabinete de red', 'description' => 'Gabinete montado en pared con sus conexiones.',
                'alt' => 'Gabinete de red cerrado junto a una pantalla en el cuarto de equipos.',
            ],
            [
                'id' => 'cuarto-equipos', 'file' => 'cuarto-equipos', 'width' => 960, 'height' => 540,
                'title' => 'Cuarto de equipos', 'description' => 'Detalle del gabinete abierto y el cableado.',
                'alt' => 'Gabinete de red abierto junto a una pantalla.',
            ],
            [
                'id' => 'torre-comunicaciones', 'file' => 'torre-comunicaciones', 'width' => 960, 'height' => 720,
                'title' => 'Torre de comunicaciones', 'description' => 'Vista de la estructura exterior.',
                'alt' => 'Torre metálica de comunicaciones sobre el área exterior.',
            ],
            [
                'id' => 'acceso-azotea', 'file' => 'acceso-azotea', 'width' => 960, 'height' => 720,
                'title' => 'Acceso a la azotea', 'description' => 'Recorrido de trabajo junto a la fachada.',
                'alt' => 'Equipo de trabajo junto a la escalera de acceso a la azotea.',
            ],
            [
                'id' => 'revision-interior', 'file' => 'revision-interior', 'width' => 960, 'height' => 720,
                'title' => 'Revisión en interiores', 'description' => 'El equipo de trabajo revisa una pantalla instalada.',
                'alt' => 'Personal revisando una pantalla montada en un espacio interior.',
            ],
            [
                'id' => 'recorrido-edificios', 'file' => 'recorrido-edificios', 'width' => 960, 'height' => 720,
                'title' => 'Recorrido entre edificios', 'description' => 'Revisión del trabajo en campo.',
                'alt' => 'El equipo de trabajo durante un recorrido entre edificios.',
            ],
            [
                'id' => 'recorrido-exterior', 'file' => 'recorrido-exterior', 'width' => 960, 'height' => 720,
                'title' => 'Recorrido exterior', 'description' => 'Vista del equipo durante la visita en sitio.',
                'alt' => 'Personal de espaldas durante un recorrido al aire libre.',
            ],
            [
                'id' => 'revision-campo', 'file' => 'revision-campo', 'width' => 960, 'height' => 720,
                'title' => 'Revisión en campo', 'description' => 'Personal reunido durante el recorrido de trabajo.',
                'alt' => 'Grupo de trabajo reunido en el área exterior.',
            ],
            [
                'id' => 'coordinacion-sitio', 'file' => 'coordinacion-sitio', 'width' => 960, 'height' => 720,
                'title' => 'Coordinación en sitio', 'description' => 'Revisión de documentación durante el recorrido.',
                'alt' => 'Personal con documentos en el área de trabajo.',
            ],
        ],
    ],
];
