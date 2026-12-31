<?php

declare(strict_types=1);

namespace PNLdev\\JalaliCalendar;

use GuzzleHttp\\Client;
use GuzzleHttp\\ClientInterface;
use GuzzleHttp\\Exception\\GuzzleException;
use GuzzleHttp\\Psr7\\Query;
use Psr\\Http\\Message\\ResponseInterface;

class CalendarClient
{
    private ClientInterface $http;
    private string $baseUrl;
    private int $timeout;
    private string $apiKey;

    public function __construct(
        string $apiKey,
        string $baseUrl = 'https://pnldev.com',
        int $timeout = 30,
        ?ClientInterface $http = null
    ) {
        if (trim($apiKey) === '') {
            throw new \\InvalidArgumentException('وارد کردن apiKey الزامی است.');
        }
        if ($timeout < 1) {
            throw new \\InvalidArgumentException('timeout باید عددی بزرگ‌تر از صفر باشد.');
        }

        $this->baseUrl = rtrim($baseUrl, '/') . '/';
        $this->apiKey = $apiKey;
        $this->timeout = $timeout;
        $this->http = $http ?? new Client([
            'timeout' => $timeout,
            'http_errors' => false,
            'headers' => [
                'Authorization' => 'Bearer ' . $apiKey,
                'Accept' => 'application/json',
            ],
        ]);
    }

    /** @return array<string, mixed> */
    public function calendar(int $year, ?int $month = null, ?int $day = null, bool $holiday = false): array
    {
        if ($year < 1 || $year > 3000) {
            throw new \\InvalidArgumentException('year باید عددی بین ۱ تا ۳۰۰۰ باشد.');
        }
        if ($month !== null && ($month < 1 || $month > 12)) {
            throw new \\InvalidArgumentException('month باید عددی بین ۱ تا ۱۲ باشد.');
        }
        if ($day !== null && ($day < 1 || $day > 31)) {
            throw new \\InvalidArgumentException('day باید عددی بین ۱ تا ۳۱ باشد.');
        }
        if ($day !== null && $month === null) {
            throw new \\InvalidArgumentException('برای ارسال day باید month نیز مشخص شود.');
        }

        $query = ['year' => $year];
        if ($month !== null) {
            $query['month'] = $month;
        }
        if ($day !== null) {
            $query['day'] = $day;
        }
        if ($holiday) {
            $query['holiday'] = 'true';
        }

        try {
            $response = $this->http->request('GET', $this->baseUrl . 'api/calendar', [
                'query' => $query,
                'timeout' => $this->timeout,
                'http_errors' => false,
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ],
            ]);
        } catch (GuzzleException $exception) {
            throw new APIError($exception->getMessage(), null, null, $exception);
        }

        return $this->decodeResponse($response);
    }

    /** @return array<string, mixed> */
    public function getYear(int $year): array
    {
        return $this->calendar($year);
    }

    /** @return array<string, mixed> */
    public function getMonth(int $year, int $month): array
    {
        return $this->calendar($year, $month);
    }

    /** @return array<string, mixed> */
    public function getDay(int $year, int $month, int $day): array
    {
        return $this->calendar($year, $month, $day);
    }

    /** @return array<string, mixed> */
    public function getHolidays(int $year, ?int $month = null): array
    {
        return $this->calendar($year, $month, null, true);
    }

    /** @return array<string, mixed> */
    private function decodeResponse(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        $payload = json_decode($body, true);
        $status = $response->getStatusCode();

        if (!is_array($payload)) {
            throw new APIError('پاسخ وب‌سرویس JSON معتبر نیست.', $status, null);
        }
        if ($status < 200 || $status >= 300) {
            $message = $payload['message'] ?? $payload['result'] ?? 'درخواست به وب‌سرویس ناموفق بود.';
            throw new APIError((string) $message, $status, $payload);
        }
        if (($payload['status'] ?? null) === false) {
            throw new APIError((string) ($payload['result'] ?? 'وب‌سرویس درخواست را نپذیرفت.'), $status, $payload);
        }

        return $payload;
    }
}
