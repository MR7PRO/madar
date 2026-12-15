<?php

require_once dirname(__DIR__).'/vendor/autoload.php';

$cache = dirname(__DIR__).'/bootstrap/cache/config.php';
if (getenv('APP_CONFIG_CACHE') || is_file($cache)) {
    throw new RuntimeException('Tests require uncached configuration. Check APP_CONFIG_CACHE and bootstrap/cache.');
}
foreach (['APP_ENV' => 'testing', 'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'APP_CONFIG_CACHE' => $cache, 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:',
    'DB_FOREIGN_KEYS' => 'true', 'DB_URL' => '', 'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array',
    'QUEUE_CONNECTION' => 'sync', 'MAIL_MAILER' => 'array'] as $key => $value) {
    $_SERVER[$key] = $_ENV[$key] = $value;
    putenv("$key=$value");
}
