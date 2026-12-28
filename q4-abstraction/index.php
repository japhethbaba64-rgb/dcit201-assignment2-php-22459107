<?php
// Name: Ayitey Japhet | Student ID: 22459107 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 78],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 85],
    ['ID' => '10000003', 'Name' => 'Esi Quaye', 'Score' => 66],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-27'),
    new MarkdownExporter('Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
