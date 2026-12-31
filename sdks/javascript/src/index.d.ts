export interface CalendarOptions {
  year: number;
  month?: number;
  day?: number;
  holiday?: boolean;
}

export interface CalendarClientOptions {
  apiKey: string;
  baseUrl?: string;
  timeout?: number;
  fetchImpl?: typeof fetch;
}

export class PNLdevCalendarError extends Error {
  statusCode: number | null;
  payload: unknown;
}

export class APIError extends PNLdevCalendarError {}

export class CalendarClient {
  constructor(options: CalendarClientOptions);
  calendar(options: CalendarOptions): Promise<Record<string, unknown>>;
  getYear(year: number): Promise<Record<string, unknown>>;
  getMonth(year: number, month: number): Promise<Record<string, unknown>>;
  getDay(year: number, month: number, day: number): Promise<Record<string, unknown>>;
  getHolidays(year: number, month?: number): Promise<Record<string, unknown>>;
}
