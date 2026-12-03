<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the error log's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/errors',

    'groups' => [
        'site-health' => 'Si el sitio funciona como debe y qué arreglar cuando no.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Errores del sitio: PHP, trabajos de la cola, tareas programadas y navegadores de los visitantes, una fila por fallo.',
            'about' => 'Cada vez que el mismo error ocurre en el mismo lugar, se cuenta en una sola fila, con cuántas veces, a cuántos usuarios afectó y cuándo. Su página guarda la traza, la petición y lo que pasó antes. Puede enviarse un aviso por correo o Telegram cuando aparece un error nuevo o vuelve uno ya resuelto.',
            'steps' => [
                'Abra un error y lea su traza y su petición.',
                'Una vez corregido, pulse «Resolver», o «Resolver en la próxima versión» si la corrección aún no está desplegada.',
                'Pulse «Ignorar» para un error conocido que no hace daño: se sigue contando, pero sin avisos.',
            ],
            'empty' => 'Los errores aparecen aquí cuando ocurren en el sitio. Quién recibe los avisos se define en los ajustes del módulo, en «Módulos».',
            'related' => ['monitoring'],
        ],
    ],
];
