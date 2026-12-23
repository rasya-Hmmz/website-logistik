<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_home_page_returns_successful_response(): void
    {
        $this->get('/')->assertOk()->assertSee('LogiTrans');
    }

    public function test_about_page_returns_successful_response(): void
    {
        $this->get('/about')->assertOk()->assertSee('Tentang Kami');
    }

    public function test_services_page_returns_successful_response(): void
    {
        $this->get('/services')->assertOk()->assertSee('Layanan');
    }

    public function test_contact_page_returns_successful_response(): void
    {
        $this->get('/contact')->assertOk()->assertSee('Kirim Pesan');
    }

    public function test_tracking_page_returns_successful_response(): void
    {
        $this->get('/tracking')->assertOk()->assertSee('Lacak Kiriman');
    }

    public function test_sitemap_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('<urlset', $response->getContent());
    }

    public function test_unknown_route_renders_custom_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }
}
