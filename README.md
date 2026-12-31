# وب‌سرویس تقویم شمسی PNLdev

مستندات رسمی و فایل‌های موردنیاز برای استفاده از وب‌سرویس تقویم شمسی PNLdev.

- **نشانی API:** `GET https://pnldev.com/api/calendar`
- **مستندات آنلاین:** https://pnldev.com/fa/api-doc/calendar
- **مجموعه درخواست‌های Postman:** [دانلود و مشاهده فایل](postman/PNLdev-Jalali-Calendar.postman_collection.json)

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
