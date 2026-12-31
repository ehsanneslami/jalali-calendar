"""خطاهای کتابخانه تقویم PNLdev."""


class PNLdevCalendarError(Exception):
    """خطای پایه کتابخانه."""


class APIError(PNLdevCalendarError):
    """خطای برگشتی از وب‌سرویس یا پاسخ ناموفق HTTP."""

    def __init__(self, message, status_code=None, payload=None):
        super().__init__(message)
        self.status_code = status_code
        self.payload = payload
