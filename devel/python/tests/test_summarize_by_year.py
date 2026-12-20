from decimal import Decimal

from realized_gains import parse_amount, summarize_by_year


def gain(date, cost, proceeds, gain_or_loss):
    return {
        "realization_date": date,
        "cost": f"USD {cost}",
        "proceeds": f"USD {proceeds}",
        "gain_or_loss": f"USD {gain_or_loss}",
    }


def test_parses_an_amount() -> None:
    assert parse_amount("USD -1114.48") == Decimal("-1114.48")


def test_summarizes_gains_by_year_in_year_order() -> None:
    gains = [
        gain("2023-01-03", "342.14", "375.16", "33.02"),
        gain("2022-05-18", "2111.24", "996.76", "-1114.48"),
        gain("2023-12-26", "103.74", "166.25", "62.51"),
    ]

    assert summarize_by_year(gains) == [
        {
            "year": "2022",
            "count": 1,
            "cost": Decimal("2111.24"),
            "proceeds": Decimal("996.76"),
            "gain_or_loss": Decimal("-1114.48"),
        },
        {
            "year": "2023",
            "count": 2,
            "cost": Decimal("445.88"),
            "proceeds": Decimal("541.41"),
            "gain_or_loss": Decimal("95.53"),
        },
    ]
