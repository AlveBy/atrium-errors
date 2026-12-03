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
        'site-health' => 'Ob die Website richtig läuft und was zu beheben ist, wenn nicht.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Fehler der Website: PHP, Queue-Jobs, geplante Aufgaben und Browser der Besucher, eine Zeile pro Fehler.',
            'about' => 'Tritt derselbe Fehler an derselben Stelle erneut auf, wird er in einer Zeile mitgezählt: wie oft, bei wie vielen Nutzern und wann. Seine Seite enthält den Trace, die Anfrage und was davor geschah. Eine Benachrichtigung per E-Mail oder Telegram ist möglich, wenn ein neuer Fehler auftritt oder ein gelöster wiederkommt.',
            'steps' => [
                'Öffnen Sie einen Fehler und lesen Sie seinen Trace und seine Anfrage.',
                'Sobald er behoben ist, klicken Sie auf „Lösen“ oder auf „Im nächsten Release lösen“, falls die Korrektur noch nicht ausgerollt ist.',
                'Klicken Sie bei einem bekannten, harmlosen Fehler auf „Ignorieren“: Er wird weiter gezählt, aber ohne Benachrichtigungen.',
            ],
            'empty' => 'Fehler erscheinen hier, wenn sie auf der Website auftreten. Wer Benachrichtigungen erhält, legen Sie in den Einstellungen des Moduls unter „Module“ fest.',
            'related' => ['monitoring'],
        ],
    ],
];
