<?php

namespace Tests\Feature;

use Tests\TestCase;

class PhaseOneSmokeTest extends TestCase
{
    public function test_storefront_home_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Divine Astrology');
    }

    public function test_admin_login_renders_and_dashboard_requires_auth(): void
    {
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('Admin Console');

        $this->get('/admin')
            ->assertRedirect('/admin/login');
    }

    public function test_setup_page_renders_successfully(): void
    {
        $this->get('/setup')
            ->assertStatus(200)
            ->assertSee('Divine Astrology Database Setup');
    }
}
