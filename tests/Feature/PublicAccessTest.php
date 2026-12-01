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

    public function test_uks_favicon_and_manifest_assets_are_configured_without_legacy_references(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('favicon.svg?v=', false)
            ->assertSee('favicon-32x32.png?v=', false)
            ->assertSee('favicon-16x16.png?v=', false)
            ->assertSee('favicon.ico?v=', false)
            ->assertSee('apple-touch-icon.png?v=', false)
            ->assertSee('manifest.json?v=', false);

        $html = strtolower($response->getContent());
        $this->assertStringNotContainsString('rianstore', $html);
        $this->assertStringNotContainsString('rian-store', $html);
        $this->assertStringNotContainsString('rian_store', $html);

        foreach ([
            'favicon.ico',
            'favicon.svg',
            'favicon-16x16.png',
            'favicon-32x32.png',
            'apple-touch-icon.png',
            'icons/icon-192x192.png',
            'icons/icon-512x512.png',
            'manifest.json',
        ] as $asset) {
            $path = public_path($asset);
            $this->assertFileExists($path);
            $this->assertGreaterThan(0, filesize($path), "Asset {$asset} harus tidak kosong.");
        }

        $manifest = json_decode((string) file_get_contents(public_path('manifest.json')), true);
        $this->assertIsArray($manifest);
        $this->assertSame('Sistem Informasi UKS', $manifest['name'] ?? null);
        $this->assertNotEmpty($manifest['icons'] ?? []);
    }
}
