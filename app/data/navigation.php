<?php
/**
 * Ukux Ulew — Estructura de Navegación del Prontuario y Footer Informativo
 */

$UX_NAV = [
    [
        'label' => 'Salud',
        'url' => '/salud',
        'children' => [
            ['label' => 'Panorama de Salud Integral', 'url' => '/salud'],
            ['label' => 'Ritmo Circadiano y Descanso', 'url' => '/salud/ritmo-circadiano-y-descanso'],
            ['label' => 'Sistema Nervioso y Calma', 'url' => '/salud/sistema-nervioso-y-estres'],
            ['label' => 'Hábitos Sostenibles (Dinacharya)', 'url' => '/salud/habitos-cotidianos'],
        ],
    ],
    [
        'label' => 'Nutrición',
        'url' => '/nutricion',
        'children' => [
            ['label' => 'Panorama de Nutrición Consciente', 'url' => '/nutricion'],
            ['label' => 'Fuego Digestivo (Agni) y Microbiota', 'url' => '/nutricion/fuego-digestivo-y-microbiota'],
            ['label' => 'Alimentación Estacional (Ritucharya)', 'url' => '/nutricion/alimentacion-estacional'],
            ['label' => 'Especias y Cocina Medicinal', 'url' => '/nutricion/especias-y-cocina-viva'],
        ],
    ],
    [
        'label' => 'Ayurveda',
        'url' => '/ayurveda',
        'children' => [
            ['label' => 'Sabiduría Ayurvédica', 'url' => '/ayurveda'],
            ['label' => 'Guía de los Tres Doshas', 'url' => '/ayurveda/doshas'],
            ['label' => 'La Miel y los Elementos Vivos', 'url' => '/ayurveda/miel-y-medicina-viva'],
        ],
    ],
    [
        'label' => 'Boticario',
        'url' => '/boticario',
    ],
    [
        'label' => 'Bienestar',
        'url' => '/bienestar',
    ],
    [
        'label' => 'Filosofía',
        'url' => '/filosofia',
    ],
    [
        'label' => 'Glosario',
        'url' => '/glosario',
    ],
    [
        'label' => 'App Móvil',
        'url' => '/aplicacion',
    ],
];

$UX_FOOTER_COLUMNS = [
    'salud_nutricion' => [
        'title' => 'Salud y Nutrición',
        'links' => [
            ['label' => 'Salud Integral', 'url' => '/salud'],
            ['label' => 'Ritmo Circadiano y Descanso', 'url' => '/salud/ritmo-circadiano-y-descanso'],
            ['label' => 'Sistema Nervioso y Calma', 'url' => '/salud/sistema-nervioso-y-estres'],
            ['label' => 'Nutrición Consciente', 'url' => '/nutricion'],
            ['label' => 'Fuego Digestivo y Microbiota', 'url' => '/nutricion/fuego-digestivo-y-microbiota'],
            ['label' => 'Alimentación Estacional', 'url' => '/nutricion/alimentacion-estacional'],
        ],
    ],
    'saberes' => [
        'title' => 'Saberes y Consulta',
        'links' => [
            ['label' => 'Sabiduría Ayurvédica', 'url' => '/ayurveda'],
            ['label' => 'Guía de los Tres Doshas', 'url' => '/ayurveda/doshas'],
            ['label' => 'La Miel y los Elementos Vivos', 'url' => '/ayurveda/miel-y-medicina-viva'],
            ['label' => 'Boticario Informativo', 'url' => '/boticario'],
            ['label' => 'Movimiento y Presencia', 'url' => '/bienestar'],
            ['label' => 'Glosario A–Z', 'url' => '/glosario'],
        ],
    ],
    'editorial' => [
        'title' => 'Ukux Ulew',
        'links' => [
            ['label' => 'App Android (APK)', 'url' => '/aplicacion'],
            ['label' => 'Filosofía y Raíz', 'url' => '/filosofia'],
            ['label' => 'Quiénes Somos y Criterio Editorial', 'url' => '/acerca'],
            ['label' => 'Contacto y Comunidad', 'url' => '/contacto'],
        ],
    ],
];
