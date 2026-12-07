<?php
declare(strict_types=1);

return [
    [
        'id' => 'industrialPhotos',
        'header_id' => 'security-gallery-title',
        'icon' => 'bi-building',
        'title' => 'Instalaciones industriales',
        'summary_prefix' => 'Videovigilancia en entornos industriales',
        'intro' => 'Cámaras, montaje y monitoreo en un entorno industrial. Selecciona una fotografía para ver los detalles de la instalación.',
        'layout' => 'featured',
        'photos' => [
            [
                'id' => 'detalle', 'file' => 'camara-detalle', 'width' => 960, 'height' => 1278,
                'title' => 'La cámara, de cerca',
                'description' => 'Detalle del equipo, su base y la caja de conexiones.',
                'alt' => 'Cámara Dahua blanca montada en una caja de conexiones bajo una estructura metálica.',
            ],
            [
                'id' => 'monitoreo', 'file' => 'monitor-vigilancia', 'width' => 960, 'height' => 541,
                'title' => 'Vista del monitoreo',
                'description' => 'Pantalla con varias vistas del sistema de videovigilancia.',
                'alt' => 'Monitor de videovigilancia con múltiples canales sobre un gabinete de conexiones abierto.',
            ],
            [
                'id' => 'estructura', 'file' => 'camara-estructura', 'width' => 960, 'height' => 1278,
                'title' => 'Montaje en estructura',
                'description' => 'Ubicación de la cámara y recorrido de la canalización.',
                'alt' => 'Cámara instalada junto a una viga y canalización metálica bajo un techo de lámina.',
            ],
            [
                'id' => 'cubierta', 'file' => 'camara-cubierta', 'width' => 960, 'height' => 1278,
                'title' => 'Cámara bajo cubierta',
                'description' => 'Vista del montaje bajo el techo de lámina.',
                'alt' => 'Cámara de seguridad fijada a un soporte bajo una cubierta de lámina junto a la fachada.',
            ],
        ],
    ],
    [
        'id' => 'aeropistaPhotos',
        'header_id' => 'security-gallery-aeropista-title',
        'icon' => 'bi-house-lock',
        'title' => 'Instalación residencial · Zona Aeropista',
        'summary_prefix' => 'Videovigilancia en vivienda cerca de la aeropista en Córdoba, Ver.',
        'intro' => 'Instalación de cámaras de seguridad para clienta cerca de la aeropista en Córdoba, Veracruz. Selecciona una fotografía para ver los detalles del montaje.',
        'layout' => 'uniform',
        'photos' => [
            [
                'id' => 'aeropista-exterior', 'file' => 'aeropista-camara-exterior', 'width' => 769, 'height' => 1024,
                'title' => 'Cámara PTZ en fachada',
                'description' => 'Equipo Wi-Fi de doble lente instalado en muro exterior con vista hacia la calle.',
                'alt' => 'Cámara de seguridad blanca 2NLF con doble antena instalada en muro azul con vista hacia la calle.',
            ],
            [
                'id' => 'aeropista-caja', 'file' => 'aeropista-caja-alimentacion', 'width' => 769, 'height' => 1024,
                'title' => 'Caja de registro y alimentación',
                'description' => 'Adaptador de corriente asegurado dentro de caja de conexiones junto al equipo.',
                'alt' => 'Caja de conexiones verde abierta con adaptador de corriente blanco asegurado junto a la cámara 2NLF.',
            ],
            [
                'id' => 'aeropista-lente', 'file' => 'aeropista-doble-lente', 'width' => 769, 'height' => 1024,
                'title' => 'Vista frontal de doble lente',
                'description' => 'Montaje en muro con lente fija superior y domo giratorio con iluminación.',
                'alt' => 'Vista frontal de cámara 2NLF de doble lente con antenas Wi-Fi montada en muro azul junto a caja de registro.',
            ],
            [
                'id' => 'aeropista-domo', 'file' => 'aeropista-domo-techo', 'width' => 576, 'height' => 1024,
                'title' => 'Domo instalado en techo',
                'description' => 'Segunda cámara fijada en losa con cableado sujeto hacia su caja de conexiones.',
                'alt' => 'Cámara tipo domo blanca y negra fijada al techo con cableado sujeto hasta una caja de registro en el muro.',
            ],
        ],
    ],
];
