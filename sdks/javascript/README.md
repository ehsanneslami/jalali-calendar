# SDK جاوااسکریپت PNLdev

**مستندات رسمی API:** https://pnldev.com/fa/api-doc/calendar

کتابخانه رسمی JavaScript برای اتصال به وب‌سرویس تقویم شمسی PNLdev.

## نصب

```bash
npm install jalali-calendar-pnldev
```

## شروع سریع

ابتدا از [پنل کاربری PNLdev](https://pnldev.com/fa/auth/login-register) یک API Key دریافت کنید:

```javascript
import { CalendarClient, APIError } from "jalali-calendar-pnldev";

const client = new CalendarClient({ apiKey: "YOUR_API_KEY" });

try {
  const year = await client.getYear(1405);
  const month = await client.getMonth(1405, 1);
  const day = await client.getDay(1405, 1, 1);
  const holidays = await client.getHolidays(1405, 1);

  console.log(day);
} catch (error) {
  if (error instanceof APIError) {
    console.error(error.message, error.statusCode);
  } else {
    throw error;
  }
}
```

## متدها

| متد | کاربرد |
|---|---|
| `getYear(year)` | تقویم کامل سال |
| `getMonth(year, month)` | تقویم یک ماه |
| `getDay(year, month, day)` | اطلاعات یک روز |
| `getHolidays(year, month?)` | تعطیلات سال یا ماه |
| `calendar(options)` | دسترسی مستقیم به پارامترهای API |

خروجی متدها Promise پاسخ JSON کامل وب‌سرویس است.

## تنظیمات

سازنده کلاینت این گزینه‌ها را می‌پذیرد:

- `apiKey`: کلید اختصاصی و الزامی API.
- `baseUrl`: نشانی پایه سرویس؛ پیش‌فرض `https://pnldev.com`.
- `timeout`: مهلت درخواست بر حسب میلی‌ثانیه؛ پیش‌فرض ۳۰۰۰۰.
- `fetchImpl`: پیاده‌سازی سفارشی Fetch؛ پیش‌فرض `fetch` محیط اجرا.

## مدیریت خطا

`APIError` شامل `statusCode` و `payload` است. این خطا برای پاسخ ناموفق HTTP، پاسخ نامعتبر و پایان مهلت درخواست استفاده می‌شود.

## توسعه

از مسیر `sdks/javascript`:

```bash
npm test
npm run check
```


