<?php
declare(strict_types=1);
namespace Atlas;

final class HolidayClient
{
    public function fetch(int $year, string $country): array
    {
        $url = "https://date.nager.at/api/v3/PublicHolidays/$year/$country";
        $context = stream_context_create(['http' => [
            'timeout' => 12,
            'ignore_errors' => true,
            'header' => "Accept: application/json\r\n",
        ]]);
        $body = @file_get_contents($url, false, $context);
        $status = $http_response_header[0] ?? '';
        if ($body === false || !str_contains($status, ' 200 ')) {
            throw new \RuntimeException('Holiday service is unavailable.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Holiday service returned an invalid response.');
        }
        return $data;
    }
}
