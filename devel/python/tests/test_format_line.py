from loader.load_trades import format_line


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
