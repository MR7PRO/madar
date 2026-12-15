<?php

use Illuminate\Contracts\Console\Kernel;

if (PHP_SAPI !== 'cli') {
    exit(1);
}
chdir(dirname(__DIR__));
$file = $argv[1] ?? '';
$root = realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR;
if (! is_file($file) || is_link($file) || realpath($file) !== $file ||
    ! str_starts_with($file, $root) || ! str_starts_with(basename($file), 'madar-') ||
    filesize($file) !== 0 || stat($file)['nlink'] !== 1 ||
    getenv('APP_CONFIG_CACHE') || file_exists('bootstrap/cache/config.php')) {
    throw new RuntimeException('A new, empty madar- file in the temporary directory and uncached configuration are required.');
}

require 'vendor/autoload.php';
foreach (['APP_ENV' => 'testing', 'APP_CONFIG_CACHE' => __DIR__.'/../bootstrap/cache/config.php',
    'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)), 'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => $file, 'DB_URL' => '', 'DB_FOREIGN_KEYS' => 'true', 'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array', 'BCRYPT_ROUNDS' => '4', 'QUEUE_CONNECTION' => 'sync'] as $key => $value) {
    $_SERVER[$key] = $_ENV[$key] = $value;
    putenv("$key=$value");
}
$app = require 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
if ($app->configurationIsCached() || ! $app->environment('testing') ||
    config('database.default') !== 'sqlite' || config('database.connections.sqlite.url') ||
    config('database.connections.sqlite.driver') !== 'sqlite' ||
    config('database.connections.sqlite.database') !== $file ||
    $app['db']->connection()->getDatabaseName() !== $file) {
    throw new RuntimeException('Unsafe effective test database.');
}
$result = $kernel->call('migrate', ['--seed' => true, '--force' => true]);
if ($result) {
    fwrite(STDERR, $kernel->output());
}
exit($result);
