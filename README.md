# PNLdev Jalali Calendar API

Official documentation and client resources for the PNLdev Jalali Calendar API.

**API endpoint:** `GET https://pnldev.com/api/calendar`  
**Online documentation:** https://pnldev.com/fa/api-doc/calendar  
**Postman Collection:** [PNLdev Jalali Calendar Collection](postman/PNLdev-Jalali-Calendar.postman_collection.json)

## Authentication

An API key is required.

1. Register or sign in at https://pnldev.com/fa/auth/login-register
2. Create an API key from your PNLdev user dashboard.
3. Send the key as a Bearer token:

```http
Authorization: Bearer YOUR_API_KEY
Accept: application/json
```

Do not commit a real API key to source control. The Postman collection uses an empty `api_key` variable as a placeholder.

Requests without a valid API key receive HTTP `401 Unauthorized`.

## Request parameters

All requests use the `GET` method and the same endpoint.

| Parameter | Required | Description |
|---|---:|---|
| `year` | Yes | Jalali year, from 1 to 3000. |
| `month` | No | Jalali month, from 1 to 12. Omit for the full year. |
| `day` | No | Day of the month, from 1 to 31; used with `month`. |
| `holiday` | No | Set to the exact value `true` to filter for holidays. Otherwise all days in the requested range are returned. |

The response includes corresponding Jalali, Hijri, and Gregorian date information, holiday status, and events.

## Examples

Full year:

```http
GET https://pnldev.com/api/calendar?year=1405
```

A month:

```http
GET https://pnldev.com/api/calendar?year=1405&month=1
```

A day:

```http
GET https://pnldev.com/api/calendar?year=1405&month=1&day=1
```

Holidays in a month:

```http
GET https://pnldev.com/api/calendar?year=1405&month=1&holiday=true
```

## Postman

Import the collection JSON from the `postman/` directory into Postman. Set the collection variables:

- `base_url`: `https://pnldev.com`
- `api_key`: your personal API key

The collection follows the official Postman Collection v2.1.0 schema and includes example requests and saved responses.

## Support

- Website documentation: https://pnldev.com/fa/api-doc/calendar
- Email: ehsann.seo@gmail.com
- Telegram: https://t.me/EhsanEslamiAm
