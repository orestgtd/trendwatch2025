from loader.load_trades import merge_by_date


def test_puts_a_days_actions_before_its_trades():

    trades = [
        {"row_id": 1, "transaction_date": "2024-11-06"},
        {"row_id": 2, "transaction_date": "2024-11-07"},
    ]
    actions = [
        {"row_id": 1, "action_date": "2024-11-07"},
    ]

    assert merge_by_date(trades, actions) == [
        ("trade", trades[0]),
        ("action", actions[0]),
        ("trade", trades[1]),
    ]


def test_keeps_trades_in_file_order_within_a_day():

    trades = [
        {"row_id": 1, "transaction_date": "2024-02-01"},
        {"row_id": 2, "transaction_date": "2024-02-01"},
    ]

    assert merge_by_date(trades, []) == [
        ("trade", trades[0]),
        ("trade", trades[1]),
    ]
