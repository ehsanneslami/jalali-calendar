"""کلاینت وب‌سرویس تقویم شمسی PNLdev."""

from urllib.parse import urljoin

import requests

from .exceptions import APIError


class CalendarClient:
    """ارتباط با API تقویم PNLdev.

    Args:
        api_key: کلید اختصاصی API.
        base_url: نشانی پایه سرویس.
        timeout: مهلت هر درخواست بر حسب ثانیه.
        session: نشست سفارشی requests؛ برای تست یا تنظیمات پیشرفته.
    """

    def __init__(
        self,
        api_key,
        base_url="https://pnldev.com",
        timeout=30,
        session=None,
    ):
        if not api_key or not str(api_key).strip():
            raise ValueError("وارد کردن api_key الزامی است.")
        self.base_url = base_url.rstrip("/") + "/"
        self.timeout = timeout
        self.session = session or requests.Session()
        self.session.headers.update(
            {
                "Authorization": f"Bearer {api_key}",
                "Accept": "application/json",
            }
        )

    def calendar(self, year, month=None, day=None, holiday=False):
        """دریافت تقویم سال، ماه، روز یا تعطیلات.

        year: سال شمسی بین ۱ تا ۳۰۰۰.
        month: ماه شمسی بین ۱ تا ۱۲ (اختیاری).
        day: روز ماه (اختیاری و فقط همراه month).
        holiday: در صورت True فقط روزهای تعطیل برگردانده می‌شوند.

        خروجی، JSON کامل وب‌سرویس به شکل dict است.
        """
        if isinstance(year, bool) or not isinstance(year, int) or not 1 <= year <= 3000:
            raise ValueError("year باید عددی بین ۱ تا ۳۰۰۰ باشد.")
        if month is not None and (
            isinstance(month, bool) or not isinstance(month, int) or not 1 <= month <= 12
        ):
            raise ValueError("month باید عددی بین ۱ تا ۱۲ باشد.")
        if day is not None and (
            isinstance(day, bool) or not isinstance(day, int) or not 1 <= day <= 31
        ):
            raise ValueError("day باید عددی بین ۱ تا ۳۱ باشد.")
        if day is not None and month is None:
            raise ValueError("برای ارسال day باید month نیز مشخص شود.")
        if not isinstance(holiday, bool):
            raise ValueError("holiday باید مقدار بولی True یا False باشد.")

        params = {"year": year}
        if month is not None:
            params["month"] = month
        if day is not None:
            params["day"] = day
        if holiday:
            params["holiday"] = "true"

        url = urljoin(self.base_url, "api/calendar")
        response = self.session.get(url, params=params, timeout=self.timeout)

        try:
            payload = response.json()
        except ValueError:
            payload = None

        if not response.ok:
            message = "درخواست به وب‌سرویس ناموفق بود."
            if isinstance(payload, dict):
                message = str(payload.get("message") or payload.get("result") or message)
            raise APIError(message, response.status_code, payload)

        if isinstance(payload, dict) and payload.get("status") is False:
            result = payload.get("result")
            raise APIError(str(result or "وب‌سرویس درخواست را نپذیرفت."), response.status_code, payload)

        if payload is None:
            raise APIError("پاسخ وب‌سرویس JSON معتبر نیست.", response.status_code)

        return payload

    def get_year(self, year):
        """دریافت تقویم کامل یک سال شمسی."""
        return self.calendar(year)

    def get_month(self, year, month):
        """دریافت تقویم یک ماه شمسی."""
        return self.calendar(year, month=month)

    def get_day(self, year, month, day):
        """دریافت اطلاعات یک روز شمسی."""
        return self.calendar(year, month=month, day=day)

    def get_holidays(self, year, month=None):
        """دریافت تعطیلات یک سال یا یک ماه شمسی."""
        return self.calendar(year, month=month, holiday=True)
