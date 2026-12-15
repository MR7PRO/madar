<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('madar:setup', function () {
    $file = database_path('database.sqlite');
    if (app()->configurationIsCached() || ! app()->environment('local') || config('database.default') !== 'sqlite' ||
        config('database.connections.sqlite.url') || ! is_file($file) || is_link($file) ||
        realpath(config('database.connections.sqlite.database')) !== realpath($file)) {
        $this->error('Demo setup requires uncached local SQLite at database/database.sqlite with no DB_URL.');

        return 1;
    }
    if (! config('app.key') && $this->call('key:generate') !== 0) {
        return 1;
    }

    return $this->call('migrate', ['--seed' => true]);
})->purpose('Initialize the local demo without dropping existing data');
