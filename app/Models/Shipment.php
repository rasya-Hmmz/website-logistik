<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    public const STATUS_LABELS = [
        'pending' => 'Menunggu Penjemputan',
        'picked_up' => 'Dijemput',
        'in_transit' => 'Dalam Perjalanan',
        'out_for_delivery' => 'Sedang Diantar',
        'delivered' => 'Terkirim',
    ];

    protected $fillable = [
        'tracking_number',
        'service_type',
        'origin',
        'destination',
        'receiver_name',
        'weight',
        'status',
        'shipped_at',
        'estimated_delivery',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'shipped_at' => 'datetime',
            'estimated_delivery' => 'date',
            'delivered_at' => 'datetime',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class)->orderByDesc('occurred_at');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }
}
