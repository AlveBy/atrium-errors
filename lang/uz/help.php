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
        'site-health' => 'Sayt kerakli darajada ishlayaptimi va ishlamasa, nimani tuzatish kerak.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Sayt xatolari: PHP, navbat vazifalari, jadval boʻyicha vazifalar va tashrif buyuruvchilar brauzerlari — har bir nosozlikka bitta qator.',
            'about' => 'Bir xil xato bir xil joyda har safar takrorlanganda, u bitta qatorda sanaladi: necha marta, nechta foydalanuvchida va qachon. Uning sahifasida trassirovka, soʻrov va xatodan oldin nima boʻlgani bor. Yangi xato paydo boʻlganda yoki hal qilingan xato qaytganda xat yoki Telegram xabari kelishi mumkin.',
            'steps' => [
                'Xatoni oching va uning trassirovkasi hamda soʻrovini oʻqing.',
                'Tuzatilgach, «Hal qilindi»ni bosing, tuzatish hali chiqarilmagan boʻlsa — «Keyingi relizda hal qilindi»ni.',
                'Zararsiz maʼlum xato uchun «Yashirish»ni bosing: u sanalishda davom etadi, lekin bildirishnomalarsiz.',
            ],
            'empty' => 'Xatolar saytda yuz berganda shu yerda paydo boʻladi. Bildirishnomalarni kim olishi «Modullar» boʻlimidagi modul sozlamalarida belgilanadi.',
            'related' => ['monitoring'],
        ],
    ],
];
