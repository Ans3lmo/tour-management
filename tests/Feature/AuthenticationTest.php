<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_home_redirects_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
    }

    public function test_guest_cannot_access_administrative_modules(): void
    {
        $routes = [
            'trips.index',
            'vehicles.index',
            'drivers.index',
            'users.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))
                ->assertRedirect(route('login'));
        }
    }

    public function test_database_is_isolated(): void
    {
        $this->assertSame('testing', app()->environment());

        $this->assertSame(
            'sqlite',
            config('database.default')
        );

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->assertSame(
            'sqlite',
            DB::connection()
                ->getPdo()
                ->getAttribute(\PDO::ATTR_DRIVER_NAME)
        );
    }
}
