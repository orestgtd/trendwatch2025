import pandas as pd

from loader.load_trades import build_action_payload


def test_build_action_payload():

    row = pd.Series({
        "Row ID": 1,
        "action_date": pd.Timestamp("2024-11-07"),
        "action_type": "REVERSE_SPLIT",
        "symbol": "SQQQ",
        "from_security_number": "55485N",
        "from_quantity": 130,
        "to_security_number": "55485P",
        "to_quantity": 26,
        "to_description": "PROSHS ULTRA SHRT QQQ-NEW",
        "amount": "3222.89",
    })

    assert build_action_payload(row) == {
        "row_id": 1,
        "action_date": "2024-11-07",
        "action_type": "REVERSE_SPLIT",
        "symbol": "SQQQ",
        "from_security_number": "55485N",
        "from_quantity": 130,
        "to_security_number": "55485P",
        "to_quantity": 26,
        "to_description": "PROSHS ULTRA SHRT QQQ-NEW",
        "amount": "3222.89",
    }
