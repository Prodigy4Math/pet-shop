<?php

return [
    'origin_latitude' => env('MIONG_SHOP_LATITUDE'),
    'origin_longitude' => env('MIONG_SHOP_LONGITUDE'),
    'fee_per_10km' => (int) env('MIONG_SHIPPING_FEE_PER_10KM', 1000),
    'max_distance_km' => (float) env('MIONG_SHIPPING_MAX_DISTANCE_KM', 100),
];
