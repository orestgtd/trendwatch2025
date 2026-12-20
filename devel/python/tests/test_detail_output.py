from decimal import Decimal

from realized_gains import format_detail_line, format_detail_total, gains_in_year


def gain(date="2023-01-03", **overrides):
    return {
        "security_number": "77H6QG",
        "symbol": "BBY",
        "description": "PUT -100 BBY'23 13JA@81",
        "realization_date": date,
        "position_type": "SHORT",
        "realization_source": "TRADE 662441",
        "base_quantity": 1,
        "trade_quantity": 1,
        "unit_type": "CONTRACTS",
        "cost": "USD 342.14",
        "proceeds": "USD 375.16",
        "gain_or_loss": "USD 33.02",
        **overrides,
    }


def test_keeps_only_the_gains_of_the_year() -> None:
    gains = [gain("2022-12-28"), gain("2023-01-03"), gain("2024-01-02")]

    assert gains_in_year(gains, "2023") == [gain("2023-01-03")]


def test_formats_a_detail_line() -> None:
    assert format_detail_line(gain()) == (
        "2023-01-03  BBY   PUT -100 BBY'23 13JA@81    SHORT  TRADE 662441"
        "               1/1       342.14       375.16        33.02"
    )


def test_shows_the_source_as_the_api_sends_it() -> None:
    line = format_detail_line(gain(realization_source="EXPIRATION 2023-03-17"))

    assert "  EXPIRATION 2023-03-17  " in line


def test_formats_the_year_total_under_the_amount_columns() -> None:
    row = {
        "year": "2023",
        "count": 87,
        "cost": Decimal("144110.94"),
        "proceeds": Decimal("150103.23"),
        "gain_or_loss": Decimal("5992.29"),
    }

    line = format_detail_total(row)

    assert line.startswith("2023 87 realized gains ")
    assert line.endswith("   144,110.94   150,103.23     5,992.29")
    assert len(line) == len(format_detail_line(gain()))
