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
        'site-health' => 'サイトが正しく動いているか、動いていないときに何を直すか。',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'サイトのエラーです（PHP、キューのジョブ、スケジュールされたタスク、訪問者のブラウザー）。不具合ごとに 1 行です。',
            'about' => '同じ場所で同じエラーが起きるたびに 1 行にまとめて数え、頻度、影響を受けたユーザー数、発生日時を記録します。エラーのページには、トレース、リクエスト、その前に起きたことが載っています。新しいエラーが出たときや、解決済みのエラーが再発したときに、メールや Telegram で通知を送れます。',
            'steps' => [
                'エラーを開き、トレースとリクエストを読みます。',
                '修正したら「解決」を押します。修正がまだデプロイされていなければ「次のリリースで解決」を押します。',
                '害のない既知のエラーには「無視」を押します。カウントは続きますが、通知は届きません。',
            ],
            'empty' => 'サイトでエラーが起きると、ここに表示されます。通知を受け取る人は、「モジュール」にあるこのモジュールの設定で決めます。',
            'related' => ['monitoring'],
        ],
    ],
];
