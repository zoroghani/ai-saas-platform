<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Ensure we're using test database
        config(['database.default' => 'testing']);
        
        // Refresh the application instance
        $this->refreshApplication();
        
        // Run migrations
        $this->artisan('migrate:fresh');
        
        // Seed any necessary data
        $this->seed();
    }
}
