# وب‌سرویس تقویم شمسی PNLdev

مستندات رسمی و فایل‌های موردنیاز برای استفاده از وب‌سرویس تقویم شمسی PNLdev.


[![آزمون‌های Python](https://github.com/ehsanneslami/jalali-calendar/actions/workflows/tests-python.yml/badge.svg?branch=main)](https://github.com/ehsanneslami/jalali-calendar/actions/workflows/tests-python.yml)
[![آزمون‌های JavaScript و PHP](https://github.com/ehsanneslami/jalali-calendar/actions/workflows/tests-javascript-php.yml/badge.svg?branch=main)](https://github.com/ehsanneslami/jalali-calendar/actions/workflows/tests-javascript-php.yml)

- **نشانی API:** `GET https://pnldev.com/api/calendar`
- **مستندات آنلاین:** https://pnldev.com/fa/api-doc/calendar
- **مجموعه درخواست‌های Postman:** [دانلود و مشاهده فایل](postman/PNLdev-Jalali-Calendar.postman_collection.json)

## دریافت SDKها

نسخه‌های منتشرشده کتابخانه‌ها از مخازن رسمی زیر قابل دریافت هستند:

| زبان | نام بسته | مخزن انتشار |
|---|---|---|
| Python | `jalali-calendar` | [PyPI](https://pypi.org/project/jalali-calendar/) |
| JavaScript | `jalali-calendar-pnldev` | [npm](https://www.npmjs.com/package/jalali-calendar-pnldev) |
| PHP | `ehsanneslami/jalali-calendar` | [Packagist](https://packagist.org/packages/ehsanneslami/jalali-calendar) |

## کتابخانه Python

برای استفاده از API در پروژه‌های پایتون، می‌توانید SDK رسمی را با pip نصب کنید:

```bash
pip install jalali-calendar
```

### نمونه استفاده

ابتدا یک API Key از پنل کاربری PNLdev دریافت کنید و آن را به کلاینت بدهید:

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

### متدهای SDK

| متد | کاربرد |
|---|---|
| `get_year(year)` | دریافت تقویم کامل سال |
| `get_month(year, month)` | دریافت تقویم ماه |
| `get_day(year, month, day)` | دریافت اطلاعات یک روز |
| `get_holidays(year, month=None)` | دریافت تعطیلات سال یا ماه |
| `calendar(year, month=None, day=None, holiday=False)` | دسترسی مستقیم به همه پارامترهای API |

خروجی متدها، پاسخ کامل JSON وب‌سرویس به شکل `dict` پایتون است. برای مدیریت خطاهای HTTP یا خطاهای اعلام‌شده از سوی API می‌توانید از استثنای `APIError` استفاده کنید:

```python
from jalali_calendar import CalendarClient, APIError

client = CalendarClient(api_key="YOUR_API_KEY")

try:
    result = client.get_year(1405)
except APIError as error:
    print("خطا:", error)
    print("کد HTTP:", error.status_code)
```

پارامتر `timeout` نیز هنگام ساخت کلاینت قابل تنظیم است و مقدار پیش‌فرض آن ۳۰ ثانیه است.

## کتابخانه JavaScript

برای نصب در پروژه‌های Node.js:

```bash
npm install jalali-calendar-pnldev
```

نمونه استفاده:

```javascript
import { CalendarClient } from "jalali-calendar-pnldev";

const client = new CalendarClient({ apiKey: "YOUR_API_KEY" });
const year = await client.getYear(1405);
const day = await client.getDay(1405, 1, 1);
```

راهنمای کامل: [SDK جاوااسکریپت](sdks/javascript/README.md)

## کتابخانه PHP

برای نصب با Composer:

```bash
composer require ehsanneslami/jalali-calendar
```

نمونه استفاده:

```php
use PNLdev\JalaliCalendar\CalendarClient;

$client = new CalendarClient('YOUR_API_KEY');
$year = $client->getYear(1405);
$day = $client->getDay(1405, 1, 1);
```

راهنمای کامل: [SDK PHP](sdks/php/README.md)

> بسته PHP از ریشه مخزن Composer منتشر می‌شود؛ به همین دلیل Composer کد SDK را از همین مخزن دریافت می‌کند.

## احراز هویت

برای استفاده از API، داشتن کلید اختصاصی (API Key) الزامی است.

۱. در سایت PNLdev ثبت‌نام کنید یا وارد حساب کاربری خود شوید:
   https://pnldev.com/fa/auth/login-register

۲. از پنل کاربری خود یک API Key بسازید.

۳. کلید را در هدر درخواست به‌صورت Bearer Token ارسال کنید:

```http
Authorization: Bearer YOUR_API_KEY
Accept: application/json
```

**نکته امنیتی:** کلید واقعی خود را در مخزن عمومی GitHub یا در اختیار دیگران قرار ندهید. در مجموعه Postman، مقدار متغیر `api_key` خالی است و باید آن را با کلید شخصی خودتان تنظیم کنید.

در صورت ارسال‌نشدن کلید یا نامعتبر بودن آن، پاسخ HTTP با کد `401 Unauthorized` برگردانده می‌شود.

## پارامترهای درخواست

تمام درخواست‌ها با متد `GET` و از طریق نشانی اصلی API ارسال می‌شوند.

| پارامتر | الزامی | توضیحات |
|---|---|---|
| `year` | بله | سال شمسی؛ عددی بین ۱ تا ۳۰۰۰ |
| `month` | خیر | ماه شمسی؛ عددی بین ۱ تا ۱۲. در صورت ارسال‌نشدن، اطلاعات کل سال برگردانده می‌شود. |
| `day` | خیر | روز ماه؛ عددی بین ۱ تا ۳۱ و فقط همراه با پارامتر `month` |
| `holiday` | خیر | با مقدار دقیق `true`، فقط روزهای تعطیل برگردانده می‌شوند؛ در غیر این صورت همه روزهای بازه نمایش داده می‌شوند. |

خروجی API شامل اطلاعات تاریخ شمسی، قمری و میلادی، وضعیت تعطیلی و مناسبت‌های هر روز است.

## نمونه درخواست‌ها

**دریافت تقویم کامل یک سال:**

```http
GET https://pnldev.com/api/calendar?year=1405
```

**دریافت تقویم یک ماه:**

```http
GET https://pnldev.com/api/calendar?year=1405&month=1
```

**دریافت اطلاعات یک روز:**

```http
GET https://pnldev.com/api/calendar?year=1405&month=1&day=1
```

**دریافت تعطیلات یک ماه:**

```http
GET https://pnldev.com/api/calendar?year=1405&month=1&holiday=true
```

## استفاده از Postman

فایل موجود در پوشه `postman/` را در نرم‌افزار Postman وارد کنید. سپس متغیرهای مجموعه را تنظیم کنید:

- `base_url`: مقدار `https://pnldev.com`
- `api_key`: کلید اختصاصی API که از پنل کاربری دریافت کرده‌اید.

این فایل بر اساس استاندارد **Postman Collection v2.1.0** تهیه شده و شامل درخواست‌های نمونه و پاسخ‌های ذخیره‌شده است.

## ارتباط و پشتیبانی

- **مستندات:** https://pnldev.com/fa/api-doc/calendar
- **ایمیل:** ehsann.seo@gmail.com
- **تلگرام:** https://t.me/EhsanEslamiAm
