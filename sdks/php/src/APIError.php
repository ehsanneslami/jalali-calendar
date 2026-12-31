<?php

declare(strict_types=1);

namespace PNLdev\\JalaliCalendar;

class APIError extends PNLdevCalendarError
{
    /** @param array<string, mixed>|null $payload */
    public function __construct(
        string $message,
        public readonly ?int $statusCode = null,
        public readonly ?array $payload = null,
        ?\\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
    }
}
