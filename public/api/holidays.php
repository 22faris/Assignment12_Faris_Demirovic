<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/Holidays.php';
require_once __DIR__ . '/../../src/HolidayClient.php';

header('Content-Type: application/json; charset=utf-8');
$country = strtoupper(trim((string) ($_GET['country'] ?? '')));
$year = filter_var($_GET['year'] ?? null, FILTER_VALIDATE_INT);
if (!in_array($country, ['BA', 'HR', 'RS', 'DE', 'AT', 'SI'], true)
    || $year === false || $year === null || $year < 2000 || $year > 2100) {
    http_response_code(400);
    echo json_encode(['error' => 'Choose a supported country and a year from 2000 to 2100.']);
    exit;
}
try {
    $records = (new Atlas\HolidayClient())->fetch($year, $country);
    echo json_encode(['holidays' => Atlas\Holidays::summarize($records)], JSON_UNESCAPED_UNICODE);
} catch (RuntimeException $error) {
    http_response_code(502);
    echo json_encode(['error' => 'The holiday service is temporarily unavailable.']);
}
