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
        'site-health' => 'Se o site funciona como deve e o que corrigir quando não funciona.',
    ],

    'pages' => [
        'errors' => [
            'summary' => 'Erros do site: PHP, jobs da fila, tarefas agendadas e navegadores dos visitantes, uma linha por bug.',
            'about' => 'Toda vez que o mesmo erro acontece no mesmo lugar, ele é contado em uma única linha, com a frequência, quantos usuários foram afetados e quando. A página dele traz o trace, a requisição e o que aconteceu antes. Um alerta pode ir por e-mail ou Telegram quando surge um erro novo ou um erro resolvido volta.',
            'steps' => [
                'Abra um erro e leia o trace e a requisição.',
                'Depois de corrigido, clique em “Resolver”, ou em “Resolver na próxima versão” se a correção ainda não foi publicada.',
                'Clique em “Ignorar” para um erro conhecido que não faz mal: ele continua sendo contado, mas sem alertas.',
            ],
            'empty' => 'Os erros aparecem aqui quando acontecem no site. Quem recebe os alertas é definido nas configurações do módulo, em “Módulos”.',
            'related' => ['monitoring'],
        ],
    ],
];
