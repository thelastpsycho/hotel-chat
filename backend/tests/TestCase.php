<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Set JWT secret for all tests
        config(['jwt.secret' => 'test-secret-key-min-32-chars-long']);
        config(['jwt.algorithm' => 'HS256']);
    }
}
