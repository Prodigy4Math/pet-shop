<?php

$publicRoot = realpath(__DIR__);
$requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if ($requestPath === '/__local-inspect') {
    require dirname(__DIR__).DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'autoload.php';
    $app = require dirname(__DIR__).DIRECTORY_SEPARATOR.'bootstrap'.DIRECTORY_SEPARATOR.'app.php';
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'connection' => config('database.default'),
        'database' => config('database.connections.sqlite.database'),
        'categories' => \App\Models\Category::catRelated()->pluck('name'),
        'products' => \App\Models\Product::catRelated()->pluck('name'),
    ]);
    exit;
}
$requestedFile = realpath($publicRoot.DIRECTORY_SEPARATOR.ltrim($requestPath, '/\\'));
$storagePublicRoot = realpath(dirname(__DIR__).DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'public');
$allowedRoots = array_filter([$publicRoot, $storagePublicRoot]);

if ($requestedFile !== false && is_file($requestedFile)) {
    foreach ($allowedRoots as $root) {
        if ($requestedFile === $root || str_starts_with($requestedFile, $root.DIRECTORY_SEPARATOR)) {
            return false;
        }
    }
}

require $publicRoot.DIRECTORY_SEPARATOR.'index.php';
