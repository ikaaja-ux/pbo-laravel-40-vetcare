<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_homepage_redirects_guests_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_guests_can_load_the_login_page(): void
    {
        $response = $this->withoutVite()->get('/login');

        $response->assertOk()->assertSeeText('Masuk ke akun');
    }
}
