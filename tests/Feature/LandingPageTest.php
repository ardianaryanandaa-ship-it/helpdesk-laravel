<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_root_route_renders_the_frontend_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('frontend.layouts.main')
            ->assertSee('Bantuan IT yang cepat')
            ->assertSee('Aktivitas Layanan')
            ->assertSee('Laporkan Kendala dengan Mudah')
            ->assertSee('Dukungan teknologi informasi untuk akun, perangkat kerja, aplikasi, dan jaringan.')
            ->assertSee('Akun & Akses')
            ->assertSee('Laporkan Kendala')
            ->assertSee('Akun Pengguna')
            ->assertSee('Printer & Scanner')
            ->assertSee('Internet & Wi-Fi')
            ->assertSee('reset kata sandi')
            ->assertSee('laptop, komputer, printer')
            ->assertSee('jaringan kantor')
            ->assertSee('Ajukan Bantuan IT')
            ->assertSee(route('tickets.create'));
    }
}
