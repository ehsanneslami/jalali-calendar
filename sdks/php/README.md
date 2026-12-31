# SDK PHP PNLdev

کتابخانه رسمی PHP برای اتصال به وب‌سرویس تقویم شمسی PNLdev.

**مستندات رسمی API:** https://pnldev.com/fa/api-doc/calendar

## نصب

```bash
composer require ehsanneslami/jalali-calendar
```

## شروع سریع

ابتدا از [پنل کاربری PNLdev](https://pnldev.com/fa/auth/login-register) یک API Key دریافت کنید:

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use PNLdev\\JalaliCalendar\\CalendarClient;
use PNLdev\\JalaliCalendar\\APIError;

$client = new CalendarClient('YOUR_API_KEY');

try {
    $year = $client->getYear(1405);
    $month = $client->getMonth(1405, 1);
    $day = $client->getDay(1405, 1, 1);
    $holidays = $client->getHolidays(1405, 1);

    print_r($day);
} catch (APIError $error) {
    echo $error->getMessage();
    echo $error->statusCode;
}
```

## متدها

| متد | کاربرد |
|---|---|
| `getYear($year)` | تقویم کامل سال |
| `getMonth($year, $month)` | تقویم یک ماه |
| `getDay($year, $month, $day)` | اطلاعات یک روز |
| `getHolidays($year, $month = null)` | تعطیلات سال یا ماه |
| `calendar($year, $month = null, $day = null, $holiday = false)` | دسترسی مستقیم به پارامترهای API |

خروجی متدها، پاسخ کامل JSON وب‌سرویس به شکل آرایه PHP است.

## تنظیمات

سازنده کلاینت:

- `apiKey`: کلید اختصاصی و الزامی API.
- `baseUrl`: نشانی پایه سرویس؛ پیش‌فرض `https://pnldev.com`.
- `timeout`: مهلت درخواست بر حسب ثانیه؛ پیش‌فرض ۳۰.
- `http`: کلاینت سفارشی سازگار با Guzzle؛ برای تست یا تنظیمات پیشرفته.

## توسعه و تست

از مسیر `sdks/php`:

```bash
composer install
composer test
```
