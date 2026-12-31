<?php
declare(strict_types=1);
namespace Atlas;

final class Holidays
{
    public static function summarize(array $records): array
    {
        $holidays = [];
        foreach ($records as $record) {
            if (!is_array($record) || !isset($record['date'], $record['name'])
                || !is_string($record['date']) || !is_string($record['name'])) {
                continue;
            }
            $holidays[] = [
                'date' => $record['date'],
                'name' => $record['name'],
                'localName' => $record['localName'] ?? $record['name'],
            ];
        }
        usort($holidays, static fn(array $a, array $b): int => strcmp($a['date'], $b['date']));
        return $holidays;
    }
}
