const DEFAULT_BASE_URL = "https://pnldev.com";

export class PNLdevCalendarError extends Error {
  constructor(message, statusCode = null, payload = null) {
    super(message);
    this.name = "PNLdevCalendarError";
    this.statusCode = statusCode;
    this.payload = payload;
  }
}

export class APIError extends PNLdevCalendarError {
  constructor(message, statusCode = null, payload = null) {
    super(message, statusCode, payload);
    this.name = "APIError";
  }
}

export class CalendarClient {
  constructor({ apiKey, baseUrl = DEFAULT_BASE_URL, timeout = 30000, fetchImpl = globalThis.fetch } = {}) {
    if (typeof apiKey !== "string" || !apiKey.trim()) {
      throw new TypeError("وارد کردن apiKey الزامی است.");
    }
    if (typeof fetchImpl !== "function") {
      throw new TypeError("محیط اجرا باید از fetch پشتیبانی کند یا fetchImpl دریافت کند.");
    }
    if (!Number.isFinite(timeout) || timeout <= 0) {
      throw new TypeError("timeout باید عددی بزرگ‌تر از صفر باشد.");
    }
    this.apiKey = apiKey;
    this.baseUrl = `${String(baseUrl).replace(/\/+$/, "")}/`;
    this.timeout = timeout;
    this.fetchImpl = fetchImpl;
  }

  async calendar({ year, month, day, holiday = false } = {}) {
    if (!Number.isInteger(year) || year < 1 || year > 3000) {
      throw new RangeError("year باید عددی بین ۱ تا ۳۰۰۰ باشد.");
    }
    if (month !== undefined && (!Number.isInteger(month) || month < 1 || month > 12)) {
      throw new RangeError("month باید عددی بین ۱ تا ۱۲ باشد.");
    }
    if (day !== undefined && (!Number.isInteger(day) || day < 1 || day > 31)) {
      throw new RangeError("day باید عددی بین ۱ تا ۳۱ باشد.");
    }
    if (day !== undefined && month === undefined) {
      throw new TypeError("برای ارسال day باید month نیز مشخص شود.");
    }
    if (typeof holiday !== "boolean") {
      throw new TypeError("holiday باید مقدار بولی true یا false باشد.");
    }

    const url = new URL("api/calendar", this.baseUrl);
    url.searchParams.set("year", String(year));
    if (month !== undefined) url.searchParams.set("month", String(month));
    if (day !== undefined) url.searchParams.set("day", String(day));
    if (holiday) url.searchParams.set("holiday", "true");

    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), this.timeout);
    let response;
    try {
      response = await this.fetchImpl(url, {
        method: "GET",
        headers: {
          Authorization: `Bearer ${this.apiKey}`,
          Accept: "application/json"
        },
        signal: controller.signal
      });
    } catch (error) {
      if (error?.name === "AbortError") {
        throw new APIError("مهلت درخواست به پایان رسید.", null, null);
      }
      throw new APIError(error?.message || "ارتباط با وب‌سرویس ناموفق بود.", null, null);
    } finally {
      clearTimeout(timer);
    }

    let payload;
    try {
      payload = await response.json();
    } catch {
      payload = null;
    }

    if (!response.ok) {
      const message = payload && typeof payload === "object"
        ? (payload.message || payload.result || "درخواست به وب‌سرویس ناموفق بود.")
        : "درخواست به وب‌سرویس ناموفق بود.";
      throw new APIError(String(message), response.status, payload);
    }
    if (payload === null) {
      throw new APIError("پاسخ وب‌سرویس JSON معتبر نیست.", response.status, null);
    }
    if (payload && typeof payload === "object" && payload.status === false) {
      throw new APIError(String(payload.result || "وب‌سرویس درخواست را نپذیرفت."), response.status, payload);
    }
    return payload;
  }

  getYear(year) {
    return this.calendar({ year });
  }

  getMonth(year, month) {
    return this.calendar({ year, month });
  }

  getDay(year, month, day) {
    return this.calendar({ year, month, day });
  }

  getHolidays(year, month) {
    return this.calendar({ year, ...(month === undefined ? {} : { month }), holiday: true });
  }
}
