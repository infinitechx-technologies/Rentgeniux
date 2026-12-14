<?php
/**
 * RentGeniux — MySQL Database Configuration (loaded from .env)
 */
require_once __DIR__ . '/env.php';

return [
    'host'    => (string)rg_env('DB_HOST', '127.0.0.1'),
    'port'    => (int)rg_env('DB_PORT', 3306),
    'dbname'  => (string)rg_env('DB_NAME', 'rentgeniux'),
    'user'    => (string)rg_env('DB_USER', 'root'),
    'pass'    => (string)rg_env('DB_PASS', ''),
    'charset' => 'utf8mb4',
];
