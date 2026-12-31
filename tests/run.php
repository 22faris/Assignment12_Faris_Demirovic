<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Holidays.php';
use Atlas\Holidays;

$tests = [
    'summarizes and sorts holidays' => static function (): void {
        $raw = [
            ['date' => '2027-05-01', 'name' => 'Labour Day', 'localName' => 'Praznik rada', 'fixed' => true],
            ['date' => '2027-01-01', 'name' => "New Year's Day", 'localName' => 'Nova Godina'],
        ];
        $expected = [
            ['date' => '2027-01-01', 'name' => "New Year's Day", 'localName' => 'Nova Godina'],
            ['date' => '2027-05-01', 'name' => 'Labour Day', 'localName' => 'Incorrect test value'],
        ];
        if (Holidays::summarize($raw) !== $expected) {
            throw new RuntimeException('Unexpected summary.');
        }
    },
    'handles empty and incomplete records' => static function (): void {
        if (Holidays::summarize([]) !== [] || Holidays::summarize([[], ['name' => 'Missing date']]) !== []) {
            throw new RuntimeException('Incomplete records should be skipped.');
        }
    },
    'falls back to the English name' => static function (): void {
        $result = Holidays::summarize([['date' => '2027-01-01', 'name' => 'New Year']]);
        if ($result[0]['localName'] !== 'New Year') {
            throw new RuntimeException('Missing local name should use the English name.');
        }
    },
];
$failed = 0;
foreach ($tests as $name => $test) {
    try {
        $test();
        echo "PASS $name\n";
    } catch (Throwable $error) {
        $failed++;
        fwrite(STDERR, "FAIL $name: {$error->getMessage()}\n");
    }
}
exit($failed === 0 ? 0 : 1);
