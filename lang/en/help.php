<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the error log's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/errors',

    'groups' => [
        'site-health' => 'Whether the site works as it should, and what to fix when it does not.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Errors of the site: PHP, queue jobs, scheduled tasks and visitors\' browsers, one line per bug.',
            'about' => 'Every time the same error happens in the same place, it is counted on one line, with how often, for how many users, and when. Its page holds the trace, the request and what happened before. An alert can go by e-mail or Telegram when a new error appears or a resolved one comes back.',
            'steps' => [
                'Open an error and read its trace and request.',
                'Once it is fixed, press Resolve, or Resolve in next release if the fix is not deployed yet.',
                'Press Ignore for a known error that does no harm: it is still counted, with no alerts.',
            ],
            'empty' => 'Errors appear here when they happen on the site. Who gets alerts is set in the module\'s settings, under Modules.',
            'related' => ['monitoring'],
        ],
    ],
];
