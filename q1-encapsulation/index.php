<?php
// Name: Ayitey Japhet | Student ID: 22459107 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'accepted' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('22459107', 'Ayitey Japhet');
echo $record->studentId . ' ' . $record->getName() . PHP_EOL;

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('DCIT 203 = 72', $record->addScore('DCIT 203', 72));
show('MATH 223 = 64.5', $record->addScore('MATH 223', 64.5));
show('UGRC 210 = 101', $record->addScore('UGRC 210', 101));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201 = 60', $record->addScore('dcit201', 60));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGRC 210'] as $code) {
    echo "$code grade: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
