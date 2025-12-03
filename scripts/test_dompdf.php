<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
try {
    $wrapper = $app->make('dompdf.wrapper');
    echo "DOMPDF wrapper resolved\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
