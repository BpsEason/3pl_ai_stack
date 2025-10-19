<?php

// config/tenancy.php 簡化配置 for Swift 3PL 多租戶平台
return [
    'storage_drivers' => [
        'db' => [
            'driver' => 'db',
            'database' => env('TENANCY_DEFAULT_ID', 'tenant1'),
        ],
    ],
    'db' => [
        'prefix' => env('TENANCY_DB_PREFIX', 'tenant_'),
        'suffix' => '',
    ],
    'migration_paths' => [
        database_path('migrations/tenant'), // 假設租戶 migration 都在這裡
    ],
    // V2 架構：使用 Web Routes 中介層隔離租戶流量
    'routes' => [
        'tenant' => ['web', 'api', \Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain::class],
    ],
];
