<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        // El entorno del sandbox define APP_ENV=PROD a nivel de sistema; se
        // fuerza "testing" en todas las formas en que PHP expone variables
        // para que Laravel desactive CSRF y use la base de datos de prueba.
        putenv('APP_ENV=testing');
        $_ENV['APP_ENV'] = 'testing';
        $_SERVER['APP_ENV'] = 'testing';

        parent::setUp();
    }
}
