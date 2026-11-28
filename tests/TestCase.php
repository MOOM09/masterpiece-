<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app['db']->connection();

        if (
            !$app->environment('testing') ||
            $connection->getDriverName() !== 'mysql' ||
            $connection->getDatabaseName() !== 'visit_jordan_testing'
        ) {
            throw new RuntimeException('Unsafe testing environment.');
        }

        $database = $connection
            ->selectOne('SELECT DATABASE() AS db')->db;

        if ($database !== 'visit_jordan_testing') {
            throw new RuntimeException(
                'Unsafe testing database: ' . $database
            );
        }

        return $app;
    }
}