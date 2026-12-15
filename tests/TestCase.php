<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        if ($app->configurationIsCached() || ! $app->environment('testing') ||
            config('database.default') !== 'sqlite' || config('database.connections.sqlite.url') ||
            config('database.connections.sqlite.driver') !== 'sqlite' ||
            config('database.connections.sqlite.database') !== ':memory:' ||
            $app['db']->connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Refusing a non-memory database before RefreshDatabase.');
        }

        return $app;
    }
}
