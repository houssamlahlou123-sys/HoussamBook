<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_the_admin_profile(): void
    {
        $this->seed();

        $this->assertDatabaseHas('profiles', [
            'email' => 'houssam.lahlou123@gmail.com',
            'role' => 'admin',
        ]);
    }
}
