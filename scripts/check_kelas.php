<?php
// Check kelas data using Laravel models
// Usage: php scripts/check_kelas.php
$basePath = dirname(__DIR__);
require $basePath . '/vendor/autoload.php';

$app = require_once $basePath . '/bootstrap/app.php';

$kelasList = \App\Models\Kelas::all();
echo "Total Kelas: " . count($kelasList) . "\n";
foreach ($kelasList as $kelas) {
    echo "- " . $kelas->nama_kelas . " (" . $kelas->barcode . ")\n";
}
?>
