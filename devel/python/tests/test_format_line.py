from loader.load_trades import format_line, format_action_line


ACTION = {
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


def payload():
    return {
        "row_id": 12,
        "transaction_date": "2023-01-03",
        "trade_number": "662441",
        "symbol": "BBY",
        "trade_action": "SELL",
        "position_effect": "OPEN",
        "trade_quantity": 1,
        "unit_type": "CONTRACTS",
        "unit_price": "3.75",
    }


def test_formats_an_accepted_trade() -> None:
    assert format_line(payload(), 200) == (
        "   12  2023-01-03  662441  BBY   SELL OPEN      1 CONTRACTS @     3.75  ok"
    )


def test_formats_a_rejected_trade_with_its_status() -> None:
    assert format_line(payload(), 422).endswith("  422")


def test_formats_an_accepted_action():

    assert format_action_line(ACTION, 200) == (
        "   A1  2024-11-07  SQQQ  REVERSE_SPLIT  130 55485N -> 26 55485P  ok"
    )


def test_formats_a_rejected_action_with_its_status():

    assert format_action_line(ACTION, 422) == (
        "   A1  2024-11-07  SQQQ  REVERSE_SPLIT  130 55485N -> 26 55485P  422"
    )
