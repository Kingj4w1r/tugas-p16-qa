<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    /**
     * Root (/) redirect ke /perpus/login — cek 302 lalu halaman login 200.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Root redirect ke login perpustakaan
        $response = $this->get('/');
        $response->assertStatus(302);
        $response->assertRedirect('/perpus/login');

        // Halaman login sendiri harus 200
        $this->get('/perpus/login')->assertStatus(200);
    }
}
