from types import SimpleNamespace

from loader.load_trades import submit_all


def fake_post(statuses):
    calls = []

    def post(url, json, **kwargs):
        calls.append(json)
        return SimpleNamespace(
            status_code=statuses[len(calls) - 1],
            text="{}",
            json=lambda: {"error": "Rejected."},
        )

    return post, calls


def payloads(count):
    return [
        {
            "row_id": n,
            "transaction_date": "2023-01-03",
            "trade_number": str(n),
            "symbol": "BBY",
            "trade_action": "SELL",
            "position_effect": "OPEN",
            "trade_quantity": 1,
            "unit_type": "CONTRACTS",
            "unit_price": "3.75",
        }
        for n in range(1, count + 1)
    ]


def test_stops_at_the_first_rejected_trade() -> None:
    post, calls = fake_post([200, 422, 200])

    accepted = submit_all(payloads(3), post)

    assert accepted is False
    assert len(calls) == 2


def test_accepts_when_every_trade_is_accepted() -> None:
    post, calls = fake_post([200, 200])

    accepted = submit_all(payloads(2), post)

    assert accepted is True
    assert len(calls) == 2
