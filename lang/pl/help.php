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
        'site-health' => 'Czy witryna działa jak należy i co naprawić, gdy nie działa.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Błędy witryny: PHP, zadania kolejki, zadania harmonogramu i przeglądarki odwiedzających, jeden wiersz na błąd.',
            'about' => 'Za każdym razem, gdy ten sam błąd wystąpi w tym samym miejscu, jest liczony w jednym wierszu, razem z tym, jak często, u ilu użytkowników i kiedy. Jego strona zawiera ślad stosu, żądanie i to, co działo się wcześniej. Gdy pojawi się nowy błąd lub wróci rozwiązany, może zostać wysłany alert e-mailem lub przez Telegram.',
            'steps' => [
                'Otwórz błąd i przeczytaj jego ślad stosu i żądanie.',
                'Gdy zostanie naprawiony, naciśnij „Rozwiąż” albo „Rozwiąż w następnym wydaniu”, jeśli poprawka nie jest jeszcze wdrożona.',
                'Naciśnij „Ignoruj” dla znanego, nieszkodliwego błędu: nadal jest liczony, ale bez alertów.',
            ],
            'empty' => 'Błędy pojawiają się tutaj, gdy wystąpią w witrynie. Kto dostaje alerty, ustawia się w ustawieniach modułu, w sekcji „Moduły”.',
            'related' => ['monitoring'],
        ],
    ],
];
