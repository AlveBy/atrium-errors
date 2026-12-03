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
        'site-health' => '网站是否正常运行，出问题时该修什么。',
    ],

    'pages' => [
        'errors' => [
            'summary' => '网站的错误：PHP、队列任务、计划任务和访客浏览器中的错误，每个问题一行。',
            'about' => '同一个错误每次在同一位置发生，都计入同一行，并记录发生频率、影响的用户数和时间。错误页面包含调用栈、请求以及之前发生的事情。出现新错误或已解决的错误再次出现时，可以通过电子邮件或 Telegram 发送提醒。',
            'steps' => [
                '打开一个错误，阅读它的调用栈和请求。',
                '修复后点击“标记为已解决”；如果修复尚未部署，点击“在下一版本中解决”。',
                '对无害的已知错误点击“忽略”：它仍会被计数，但不再提醒。',
            ],
            'empty' => '网站上发生错误时，会显示在这里。谁接收提醒，在“模块”中本模块的设置里设置。',
            'related' => ['monitoring'],
        ],
    ],
];
