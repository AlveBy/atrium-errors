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
        'site-health' => 'Se il sito funziona come deve e cosa sistemare quando non è così.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Gli errori del sito: PHP, job in coda, attività pianificate e browser dei visitatori, una riga per bug.',
            'about' => 'Ogni volta che lo stesso errore si verifica nello stesso punto, viene contato su una sola riga, con quante volte, per quanti utenti e quando. La sua pagina contiene il trace, la richiesta e ciò che è successo prima. Un avviso può arrivare per e-mail o Telegram quando compare un nuovo errore o ne ritorna uno risolto.',
            'steps' => [
                'Apri un errore e leggi il suo trace e la sua richiesta.',
                'Una volta corretto, premi «Risolvi», oppure «Risolvi nella prossima release» se la correzione non è ancora online.',
                'Premi «Ignora» per un errore noto e innocuo: viene ancora contato, ma senza avvisi.',
            ],
            'empty' => 'Gli errori compaiono qui quando si verificano sul sito. Chi riceve gli avvisi si imposta nelle impostazioni del modulo, in «Moduli».',
            'related' => ['monitoring'],
        ],
    ],
];
