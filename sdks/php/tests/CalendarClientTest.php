<?php

declare(strict_types=1);

namespace PNLdev\JalaliCalendar\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use PNLdev\JalaliCalendar\APIError;
use PNLdev\JalaliCalendar\CalendarClient;

final class CalendarClientTest extends TestCase
{
    public function testFetchesYearWithBearerAuthentication(): void
    {
        $mock = new MockHandler([new Response(200, [], '{"status":true,"result":[]}')]);
        $history = [];
        $stack = HandlerStack::create($mock);
        $stack->push(\GuzzleHttp\Middleware::history($history));
        $http = new Client(['handler' => $stack]);

        $client = new CalendarClient('secret-key', 'https://pnldev.com', 30, $http);
        $this->assertSame(['status' => true, 'result' => []], $client->getYear(1405));
        $this->assertSame('year=1405', $history[0]['request']->getUri()->getQuery());
        $this->assertSame('Bearer secret-key', $history[0]['request']->getHeaderLine('Authorization'));
    }

    public function testAddsDateAndHolidayParameters(): void
    {
        $mock = new MockHandler([new Response(200, [], '{"data":[]}')]);
        $history = [];
        $stack = HandlerStack::create($mock);
        $stack->push(\GuzzleHttp\Middleware::history($history));
        $client = new CalendarClient('secret-key', 'https://pnldev.com', 30, new Client(['handler' => $stack]));

        $client->calendar(1405, 1, 1, true);
        parse_str($history[0]['request']->getUri()->getQuery(), $query);
        $this->assertSame(['year' => '1405', 'month' => '1', 'day' => '1', 'holiday' => 'true'], $query);
    }

    public function testRejectsInvalidYear(): void
    {
        $client = new CalendarClient('secret-key');
        $this->expectException(\InvalidArgumentException::class);
        $client->getYear(0);
    }

    public function testMapsHttpErrorsToApiError(): void
    {
        $mock = new MockHandler([new Response(401, [], '{"message":"Unauthorized"}')]);
        $client = new CalendarClient('secret-key', 'https://pnldev.com', 30, new Client(['handler' => $mock]));

        try {
            $client->getYear(1405);
            self::fail('Expected APIError was not thrown.');
        } catch (APIError $error) {
            $this->assertSame(401, $error->statusCode);
            $this->assertSame('Unauthorized', $error->getMessage());
        }
    }
}
