from types import SimpleNamespace

from loader.load_trades import ACTIONS_API_URL, API_URL, submit_all


ACTION = ("action", {
    "row_id": 1,
    "action_date": "2024-11-07",
    "action_type": "REVERSE_SPLIT",
    "symbol": "SQQQ",
    "from_security_number": "55485N",
    "from_quantity": 130,
    "to_security_number": "55485P",
    "to_quantity": 26,
})


def fake_post(statuses):
    calls = []

    def post(url, json, **kwargs):
        calls.append((url, json))
        return SimpleNamespace(
            status_code=statuses[len(calls) - 1],
            text="{}",
            json=lambda: {"error": "Rejected."},
        )

    return post, calls


def trades(count):
    return [
        ("trade", {
            "row_id": n,
            "transaction_date": "2023-01-03",
            "trade_number": str(n),
            "symbol": "BBY",
            "trade_action": "SELL",
            "position_effect": "OPEN",
            "trade_quantity": 1,
            "unit_type": "CONTRACTS",
            "unit_price": "3.75",
        })
        for n in range(1, count + 1)
    ]


def test_stops_at_the_first_rejected_trade() -> None:
    post, calls = fake_post([200, 422, 200])

    accepted = submit_all(trades(3), post)

    assert accepted is False
    assert len(calls) == 2


def test_accepts_when_every_trade_is_accepted() -> None:
    post, calls = fake_post([200, 200])

    accepted = submit_all(trades(2), post)

    assert accepted is True
    assert len(calls) == 2


def test_sends_each_item_to_its_own_url() -> None:
    post, calls = fake_post([200, 200])

    submit_all([ACTION] + trades(1), post)

    assert [url for url, _ in calls] == [ACTIONS_API_URL, API_URL]


def test_names_a_rejected_action_by_its_row(capsys) -> None:
    post, _ = fake_post([422])

    submit_all([ACTION], post)

    assert "Load stopped at row A1." in capsys.readouterr().out
