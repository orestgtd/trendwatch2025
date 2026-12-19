import pandas as pd

from loader.load_trades import build_payload


def make_row(**overrides):
    row = {
        "Row ID": 1,
        "transaction_date": pd.Timestamp("2022-12-19"),
        "security_number": "219794",
        "symbol": "DVN",
        "description": "DEVON ENERGY CORP",
        "trade_number": "000945",
        "trade_action": "BUY",
        "position_effect": "OPEN",
        "trade_quantity": 100,
        "unit_type": "SHARES",
        "unit_price": 71.00,
        "commission": 15.00,
        "us_tax": 0,
        "expiration_date": pd.NaT,
        "assigned_option": float("nan"),
    }
    return pd.Series({**row, **overrides})


def test_formats_dates() -> None:
    payload = build_payload(make_row(expiration_date=pd.Timestamp("2023-01-20")))

    assert payload["transaction_date"] == "2022-12-19"
    assert payload["expiration_date"] == "2023-01-20"


def test_sends_no_expiration_date_when_empty() -> None:
    payload = build_payload(make_row())

    assert payload["expiration_date"] is None


def test_leaves_out_a_missing_assigned_option() -> None:
    payload = build_payload(make_row())

    assert "assigned_option" not in payload


def test_leaves_out_a_blank_assigned_option() -> None:
    payload = build_payload(make_row(assigned_option="   "))

    assert "assigned_option" not in payload


def test_strips_the_assigned_option() -> None:
    payload = build_payload(make_row(assigned_option=" 77JQD8 "))

    assert payload["assigned_option"] == "77JQD8"
