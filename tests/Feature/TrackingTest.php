<?php

namespace Tests\Feature;

use App\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_page_without_query_shows_search_form(): void
    {
        $this->get('/tracking')
            ->assertOk()
            ->assertSee('Lacak Kiriman')
            ->assertSee('LT-2026-0001');
    }

    public function test_tracking_page_shows_shipment_status_and_events(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'LT-TEST-0001',
            'service_type' => 'Express',
            'origin' => 'Jakarta',
            'destination' => 'Surabaya',
            'receiver_name' => 'Rina Kartika',
            'weight' => 2.5,
            'status' => 'in_transit',
            'shipped_at' => now()->subDay(),
            'estimated_delivery' => now()->addDay()->toDateString(),
        ]);

        $shipment->events()->create([
            'status' => 'in_transit',
            'location' => 'Gudang Sortir Bekasi',
            'description' => 'Paket masuk pusat sortir',
            'occurred_at' => now()->subHours(5),
        ]);

        $this->get('/tracking?resi=' . $shipment->tracking_number)
            ->assertOk()
            ->assertSee('LT-TEST-0001')
            ->assertSee('Dalam Perjalanan')
            ->assertSee('Gudang Sortir Bekasi')
            ->assertSee('Paket masuk pusat sortir');
    }

    public function test_tracking_page_shows_not_found_message_for_unknown_number(): void
    {
        $this->get('/tracking?resi=RESI-TIDAK-ADA')
            ->assertOk()
            ->assertSee('Nomor resi tidak ditemukan')
            ->assertSee('RESI-TIDAK-ADA');
    }
}
