<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Carbon\Carbon;

$dari = Carbon::now()->subDays(6)->toDateString();
$sampai = Carbon::now()->toDateString();

$request = Request::create('/admin/laporan/pdf', 'GET', [
    'mode' => 'range',
    'dari_tanggal' => $dari,
    'sampai_tanggal' => $sampai,
    'layout' => 'compact',
]);

$controller = $app->make(\App\Http\Controllers\Admin\MonitoringController::class);
$response = $controller->exportPDF($request);

if (is_object($response) && method_exists($response, 'getContent')) {
    $content = $response->getContent();
    $out = __DIR__ . '/laporan-all-compact-sample.pdf';
    file_put_contents($out, $content);
    echo "Generated PDF: " . $out . PHP_EOL;
    exit(0);
}

echo "Unexpected response\n";
var_dump($response);
exit(1);
