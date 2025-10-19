<?php

use Illuminate\Support\Str;

return [
    'environments' => [
        'production' => [
            'supervisor-tenant-wave' => [
                'connection' => 'redis',
                'queue' => ['wave-process', 'high'],
                'balance' => 'auto',
                'processes' => 10,
                'tries' => 3,
            ],
        ],
        'local' => [
            'supervisor-default' => [
                'connection' => 'redis',
                'queue' => ['default'],
                'balance' => 'simple',
                'processes' => 3,
                'tries' => 1,
            ],
        ],
    ],
];
