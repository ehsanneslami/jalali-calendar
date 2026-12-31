import unittest
from unittest.mock import Mock

from jalali_calendar import CalendarClient


class CalendarClientTests(unittest.TestCase):
    def setUp(self):
        self.session = Mock()
        self.client = CalendarClient("test-key", session=self.session)

    def test_year_request(self):
        response = Mock()
        response.ok = True
        response.json.return_value = {"status": True, "result": {"sample": 1}}
        self.session.get.return_value = response

        result = self.client.get_year(1405)

        self.assertEqual(result["status"], True)
        args, kwargs = self.session.get.call_args
        self.assertEqual(args[0], "https://pnldev.com/api/calendar")
        self.assertEqual(kwargs["params"], {"year": 1405})
        self.assertEqual(kwargs["timeout"], 30)

    def test_day_request(self):
        response = Mock()
        response.ok = True
        response.json.return_value = {"status": True, "result": {}}
        self.session.get.return_value = response

        self.client.get_day(1405, 1, 2)

        self.assertEqual(
            self.session.get.call_args.kwargs["params"],
            {"year": 1405, "month": 1, "day": 2},
        )

    def test_holiday_request(self):
        response = Mock()
        response.ok = True
        response.json.return_value = {"status": True, "result": {}}
        self.session.get.return_value = response

        self.client.get_holidays(1405, 1)

        self.assertEqual(
            self.session.get.call_args.kwargs["params"],
            {"year": 1405, "month": 1, "holiday": "true"},
        )

    def test_invalid_day_without_month(self):
        with self.assertRaises(ValueError):
            self.client.calendar(1405, day=2)


if __name__ == "__main__":
    unittest.main()
