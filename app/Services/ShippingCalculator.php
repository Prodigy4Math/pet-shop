<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class ShippingCalculator
{
    public function origin(): ?array
    {
        $lat = config('shipping.origin_latitude');
        $lng = config('shipping.origin_longitude');

        return is_numeric($lat) && is_numeric($lng)
            ? ['latitude' => (float) $lat, 'longitude' => (float) $lng]
            : null;
    }

    public function quote(float $latitude, float $longitude): array
    {
        $origin = $this->origin();
        if (! $origin) {
            throw ValidationException::withMessages([
                'shipping_address' => 'Lokasi pet shop belum diatur. Tambahkan koordinat MIONG_SHOP_LATITUDE dan MIONG_SHOP_LONGITUDE di .env.',
            ]);
        }

        $distance = $this->distance($origin['latitude'], $origin['longitude'], $latitude, $longitude);
        $maxDistance = (float) config('shipping.max_distance_km', 100);
        if ($distance > $maxDistance) {
            throw ValidationException::withMessages([
                'destination_latitude' => 'Lokasi tujuan berada di luar jangkauan pengiriman '.number_format($maxDistance, 0, ',', '.').' km.',
            ]);
        }

        $chargedTenKmBlocks = (int) ceil($distance / 10);
        $fee = $chargedTenKmBlocks * (int) config('shipping.fee_per_10km', 1000);

        return ['distance_km' => round($distance, 2), 'shipping_cost' => $fee];
    }

    public function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371.0088;
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);
        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lngDelta / 2) ** 2;
        $a = min(1, max(0, $a));

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
