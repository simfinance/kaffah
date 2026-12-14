<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_login_page_can_be_opened()
    {
        $response = $this->get('/masuk');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke akun Anda');
        $response->assertSee('name="username"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="remember"', false);
        $response->assertDontSee('name="email"', false);
        $response->assertSee('login-page', false);
    }

    public function test_dashboard_redirects_guest_to_login()
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/masuk');
    }
}
