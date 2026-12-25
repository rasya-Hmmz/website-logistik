<?php

namespace Tests\Unit;

use App\Models\Shipment;
use Tests\TestCase;

class ShipmentStatusLabelTest extends TestCase
{
    public function test_status_label_translates_known_status_to_indonesian(): void
    {
        $expected = [
            'pending' => 'Menunggu Penjemputan',
            'picked_up' => 'Dijemput',
            'in_transit' => 'Dalam Perjalanan',
            'out_for_delivery' => 'Sedang Diantar',
            'delivered' => 'Terkirim',
        ];

        foreach ($expected as $status => $label) {
            $shipment = new Shipment(['status' => $status]);

            $this->assertSame($label, $shipment->statusLabel(), "Label untuk status [{$status}] tidak sesuai.");
        }
    }

    public function test_status_label_falls_back_to_capitalised_status_for_unknown_value(): void
    {
        $shipment = new Shipment(['status' => 'returned']);

        $this->assertSame('Returned', $shipment->statusLabel());
    }
}
