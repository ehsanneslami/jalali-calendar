import test from "node:test";
import assert from "node:assert/strict";
import { CalendarClient, APIError } from "../src/index.js";

const response = (payload, status = 200) => ({
  ok: status >= 200 && status < 300,
  status,
  json: async () => payload
});

test("sends authenticated year request and returns JSON", async () => {
  let requested;
  const client = new CalendarClient({
    apiKey: "test-key",
    fetchImpl: async (url, options) => {
      requested = { url: String(url), options };
      return response({ status: true, result: [] });
    }
  });
  const result = await client.getYear(1405);
  assert.equal(result.status, true);
  assert.match(requested.url, /api\/calendar\?year=1405$/);
  assert.equal(requested.options.headers.Authorization, "Bearer test-key");
});

test("adds month, day and holiday query parameters", async () => {
  let requestedUrl;
  const client = new CalendarClient({
    apiKey: "test-key",
    fetchImpl: async url => {
      requestedUrl = new URL(url);
      return response({ data: [] });
    }
  });
  await client.calendar({ year: 1405, month: 1, day: 1, holiday: true });
  assert.equal(requestedUrl.searchParams.get("month"), "1");
  assert.equal(requestedUrl.searchParams.get("day"), "1");
  assert.equal(requestedUrl.searchParams.get("holiday"), "true");
});

test("validates date parameters", async () => {
  const client = new CalendarClient({ apiKey: "test-key", fetchImpl: async () => response({}) });
  await assert.rejects(() => client.getYear(0), RangeError);
  await assert.rejects(() => client.getDay(1405, undefined, 1), TypeError);
});

test("converts unsuccessful HTTP responses to APIError", async () => {
  const client = new CalendarClient({
    apiKey: "test-key",
    fetchImpl: async () => response({ message: "Unauthorized" }, 401)
  });
  await assert.rejects(
    () => client.getYear(1405),
    error => error instanceof APIError && error.statusCode === 401 && error.message === "Unauthorized"
  );
});
