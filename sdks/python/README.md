# SDK پایتون PNLdev

کتابخانه رسمی پایتون برای اتصال به وب‌سرویس تقویم شمسی PNLdev.

**مستندات رسمی API:** https://pnldev.com/fa/api-doc/calendar

## نصب

```bash
pip install jalali-calendar
```

## شروع سریع

ابتدا از پنل کاربری PNLdev یک API Key دریافت کنید:

https://pnldev.com/fa/auth/login-register

سپس:

```python
from jalali_calendar import CalendarClient

client = CalendarClient(api_key="YOUR_API_KEY")

# تقویم کامل سال
year_data = client.get_year(1405)

# تقویم یک ماه
month_data = client.get_month(1405, 1)

# اطلاعات یک روز
day_data = client.get_day(1405, 1, 1)

# تعطیلات یک ماه
holidays = client.get_holidays(1405, 1)

print(day_data)
```

## متدها

| متد | کاربرد |
|---|---|
| `get_year(year)` | دریافت تقویم کامل سال |
| `get_month(year, month)` | دریافت تقویم ماه |
| `get_day(year, month, day)` | دریافت اطلاعات یک روز |
| `get_holidays(year, month=None)` | دریافت تعطیلات سال یا ماه |
| `calendar(year, month=None, day=None, holiday=False)` | دسترسی مستقیم به پارامترهای API |

خروجی متدها، پاسخ کامل JSON وب‌سرویس به شکل `dict` پایتون است.

## مدیریت خطا

```python
from jalali_calendar import CalendarClient, APIError

client = CalendarClient(api_key="YOUR_API_KEY")

try:
    result = client.get_year(1405)
except APIError as error:
    print("خطا:", error)
    print("کد HTTP:", error.status_code)
```

## تنظیمات

- `base_url`: نشانی پایه سرویس؛ پیش‌فرض `https://pnldev.com`
- `timeout`: مهلت درخواست بر حسب ثانیه؛ پیش‌فرض ۳۰
- `session`: نشست سفارشی از کتابخانه requests

## توسعه و اجرای تست‌ها

از مسیر `sdks/python`:

```bash
python -m pip install -e . pytest
python -m pytest
```
