<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_accessible_directly_as_home_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ringkasan Layanan UKS')
            ->assertSee('navigator.serviceWorker', false);

        $this->get('/dashboard')->assertRedirect('/');
    }

    public function test_all_application_pages_are_accessible_without_login(): void
    {
        foreach ([
            route('siswa.index'),
            route('siswa.create'),
            route('obat.index'),
            route('obat.create'),
            route('kunjungan.index'),
            route('kunjungan.create'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_removed_auth_routes_are_not_available(): void
    {
        $this->get('/login')->assertNotFound();
        $this->post('/logout')->assertNotFound();
    }
}
