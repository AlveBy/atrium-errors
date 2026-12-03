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
        'site-health' => 'Si le site fonctionne comme il faut, et quoi corriger sinon.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Les erreurs du site : PHP, tâches de file d’attente, tâches planifiées et navigateurs des visiteurs, une ligne par bogue.',
            'about' => 'Chaque fois que la même erreur se produit au même endroit, elle est comptée sur une seule ligne, avec sa fréquence, le nombre d’utilisateurs touchés et les dates. Sa page contient la trace, la requête et ce qui s’est passé avant. Une alerte peut partir par e-mail ou Telegram quand une nouvelle erreur apparaît ou qu’une erreur résolue revient.',
            'steps' => [
                'Ouvrez une erreur et lisez sa trace et sa requête.',
                'Une fois corrigée, cliquez sur « Résoudre », ou sur « Résoudre dans la prochaine version » si la correction n’est pas encore déployée.',
                'Cliquez sur « Ignorer » pour une erreur connue et sans conséquence : elle reste comptée, sans alertes.',
            ],
            'empty' => 'Les erreurs apparaissent ici quand elles se produisent sur le site. Les destinataires des alertes se règlent dans les réglages du module, sous « Modules ».',
            'related' => ['monitoring'],
        ],
    ],
];
