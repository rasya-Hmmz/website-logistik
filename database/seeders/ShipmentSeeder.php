<?php

namespace Database\Seeders;

use App\Models\Shipment;
use App\Models\ShipmentEvent;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Paket dalam perjalanan
        $inTransit = Shipment::create([
            'tracking_number' => 'LT-2026-0001',
            'service_type' => 'Express',
            'origin' => 'Jakarta Selatan',
            'destination' => 'Surabaya',
            'receiver_name' => 'Rina Kartika',
            'weight' => 2.50,
            'status' => 'in_transit',
            'shipped_at' => $now->copy()->subDay()->setTime(9, 15),
            'estimated_delivery' => $now->copy()->addDay()->toDateString(),
        ]);

        $inTransit->events()->createMany([
            [
                'status' => 'picked_up',
                'location' => 'Jakarta Selatan',
                'description' => 'Paket dijemput oleh kurir',
                'occurred_at' => $now->copy()->subDay()->setTime(9, 15),
            ],
            [
                'status' => 'in_transit',
                'location' => 'Gudang Sortir Bekasi',
                'description' => 'Paket masuk pusat sortir',
                'occurred_at' => $now->copy()->subDay()->setTime(14, 30),
            ],
            [
                'status' => 'in_transit',
                'location' => 'Cirebon',
                'description' => 'Paket dalam perjalanan menuju Surabaya',
                'occurred_at' => $now->copy()->subHours(20),
            ],
        ]);

        // 2. Paket sudah terkirim
        $delivered = Shipment::create([
            'tracking_number' => 'LT-2026-0002',
            'service_type' => 'Reguler',
            'origin' => 'Bandung',
            'destination' => 'Yogyakarta',
            'receiver_name' => 'Dewi Lestari',
            'weight' => 1.20,
            'status' => 'delivered',
            'shipped_at' => $now->copy()->subDays(4)->setTime(10, 0),
            'estimated_delivery' => $now->copy()->subDay()->toDateString(),
            'delivered_at' => $now->copy()->subDay()->setTime(11, 42),
        ]);

        $delivered->events()->createMany([
            [
                'status' => 'picked_up',
                'location' => 'Bandung',
                'description' => 'Paket dijemput oleh kurir',
                'occurred_at' => $now->copy()->subDays(4)->setTime(10, 0),
            ],
            [
                'status' => 'in_transit',
                'location' => 'Gudang Sortir Bandung',
                'description' => 'Paket masuk pusat sortir',
                'occurred_at' => $now->copy()->subDays(4)->setTime(15, 20),
            ],
            [
                'status' => 'out_for_delivery',
                'location' => 'Yogyakarta',
                'description' => 'Paket sedang diantar oleh kurir',
                'occurred_at' => $now->copy()->subDay()->setTime(8, 30),
            ],
            [
                'status' => 'delivered',
                'location' => 'Yogyakarta',
                'description' => 'Paket diterima oleh Dewi Lestari',
                'occurred_at' => $now->copy()->subDay()->setTime(11, 42),
            ],
        ]);

        // 3. Paket baru dibuat, menunggu penjemputan
        $pending = Shipment::create([
            'tracking_number' => 'LT-2026-0003',
            'service_type' => 'Kargo',
            'origin' => 'Medan',
            'destination' => 'Jakarta',
            'receiver_name' => 'Andi Pratama',
            'weight' => 12.80,
            'status' => 'pending',
            'shipped_at' => null,
            'estimated_delivery' => $now->copy()->addDays(4)->toDateString(),
        ]);

        $pending->events()->createMany([
            [
                'status' => 'pending',
                'location' => 'Medan',
                'description' => 'Resi dibuat, menunggu penjemputan kurir',
                'occurred_at' => $now->copy()->subHours(2),
            ],
        ]);
    }
}
