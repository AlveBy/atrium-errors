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
        'site-health' => 'Sitenin olması gerektiği gibi çalışıp çalışmadığı ve çalışmadığında neyin düzeltileceği.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Sitenin hataları: PHP, kuyruk işleri, zamanlanmış görevler ve ziyaretçilerin tarayıcıları; her hata için bir satır.',
            'about' => 'Aynı hata aynı yerde her oluştuğunda tek bir satırda sayılır; ne sıklıkta, kaç kullanıcıda ve ne zaman olduğu gösterilir. Hatanın sayfasında iz kaydı, istek ve öncesinde olanlar bulunur. Yeni bir hata çıktığında ya da çözülmüş bir hata geri döndüğünde e-posta veya Telegram ile uyarı gönderilebilir.',
            'steps' => [
                'Bir hatayı açın ve iz kaydını ve isteğini okuyun.',
                'Düzeltildikten sonra “Çöz” düğmesine basın; düzeltme henüz yayına alınmadıysa “Sonraki sürümde çöz” düğmesine basın.',
                'Zararsız, bilinen bir hata için “Yok say” düğmesine basın: sayılmaya devam eder ama uyarı gönderilmez.',
            ],
            'empty' => 'Sitede hatalar oluştuğunda burada görünür. Uyarıları kimin alacağı, “Modüller” altındaki modül ayarlarında belirlenir.',
            'related' => ['monitoring'],
        ],
    ],
];
