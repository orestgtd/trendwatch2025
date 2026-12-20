from decimal import Decimal

from realized_gains import format_summary_line, total_of


def year(name, count, cost, proceeds, gain_or_loss):
    return {
        "year": name,
        "count": count,
        "cost": Decimal(cost),
        "proceeds": Decimal(proceeds),
        "gain_or_loss": Decimal(gain_or_loss),
    }


def test_totals_the_years() -> None:
    years = [
        year("2022", 1, "2111.24", "996.76", "-1114.48"),
        year("2023", 2, "445.88", "541.41", "95.53"),
    ]

    assert total_of(years) == year("Total", 3, "2557.12", "1538.17", "-1018.95")


def test_formats_a_summary_line() -> None:
    line = format_summary_line(year("2023", 87, "12468.99", "12541.18", "72.19"))

    assert line == "2023     87     12,468.99     12,541.18         72.19"
