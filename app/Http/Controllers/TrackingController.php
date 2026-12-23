<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $resi = trim((string) $request->query('resi', ''));

        $shipment = null;
        $searched = $resi !== '';

        if ($searched) {
            $request->validate([
                'resi' => ['string', 'max:50'],
            ]);

            $shipment = Shipment::where('tracking_number', $resi)->first();
        }

        return view('tracking', [
            'resi' => $resi,
            'shipment' => $shipment,
            'searched' => $searched,
        ]);
    }
}
