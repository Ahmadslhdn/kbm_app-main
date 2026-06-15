<?php
require __DIR__ . '/../vendor/autoload.php';

use Smalot\PdfParser\Parser;

$src = __DIR__ . '/../Revisi After Sempro.md';
$out = __DIR__ . '/revisi_after_sempro.txt';

if (!file_exists($src)) {
    echo "Source file not found: $src\n";
    exit(1);
}

$parser = new Parser();
try {
    $pdf = $parser->parseFile($src);
    $text = $pdf->getText();
    file_put_contents($out, $text);
    echo "Extracted to: $out\n";
} catch (Exception $e) {
    echo "Error parsing PDF: " . $e->getMessage() . "\n";
    exit(1);
}
