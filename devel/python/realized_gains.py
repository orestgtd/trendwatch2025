import argparse
from decimal import Decimal
import requests

api_url = 'http://nginx/api/realized_gains'


def parse_amount(amount):

    return Decimal(amount.split()[-1])


def summarize_by_year(gains):

    years = {}

    for gain in gains:
        year = gain["realization_date"][:4]
        totals = years.setdefault(year, {
            "year": year,
            "count": 0,
            "cost": Decimal("0"),
            "proceeds": Decimal("0"),
            "gain_or_loss": Decimal("0"),
        })

        totals["count"] += 1
        for field in ("cost", "proceeds", "gain_or_loss"):
            totals[field] += parse_amount(gain[field])

    return [years[year] for year in sorted(years)]


def total_of(years):

    return {
        "year": "Total",
        "count": sum(row["count"] for row in years),
        "cost": sum((row["cost"] for row in years), Decimal("0")),
        "proceeds": sum((row["proceeds"] for row in years), Decimal("0")),
        "gain_or_loss": sum((row["gain_or_loss"] for row in years), Decimal("0")),
    }


def format_summary_line(row):

    return (
        f"{row['year']:<5} "
        f"{row['count']:>5}  "
        f"{row['cost']:>12,.2f}  "
        f"{row['proceeds']:>12,.2f}  "
        f"{row['gain_or_loss']:>12,.2f}"
    )


def gains_in_year(gains, year):

    return [gain for gain in gains if gain["realization_date"].startswith(year)]


def format_detail_line(gain):

    quantity = f"{gain['trade_quantity']}/{gain['base_quantity']}"

    return (
        f"{gain['realization_date']}  "
        f"{gain['symbol']:<5} "
        f"{gain['description']:<25}  "
        f"{gain['position_type']:<5}  "
        f"{gain['realization_source']:<21}  "
        f"{quantity:>7}  "
        f"{parse_amount(gain['cost']):>11,.2f}  "
        f"{parse_amount(gain['proceeds']):>11,.2f}  "
        f"{parse_amount(gain['gain_or_loss']):>11,.2f}"
    )


def format_detail_total(row):

    label = f"{row['year']} {row['count']} realized gains"

    return (
        f"{label:<82}  "
        f"{row['cost']:>11,.2f}  "
        f"{row['proceeds']:>11,.2f}  "
        f"{row['gain_or_loss']:>11,.2f}"
    )


def print_summary(gains):

    years = summarize_by_year(gains)

    print(f"{'Year':<5} {'Gains':>5}  {'Cost':>12}  {'Proceeds':>12}  {'Gain/Loss':>12}")

    for row in years:
        print(format_summary_line(row))

    print(format_summary_line(total_of(years)))


def print_detail(gains, year):

    year_gains = sorted(gains_in_year(gains, year), key=lambda gain: gain["realization_date"])

    print(
        f"{'Date':<10}  {'Sym':<5} {'Description':<25}  {'Pos':<5}  "
        f"{'Source':<21}  {'Qty':>7}  {'Cost':>11}  {'Proceeds':>11}  {'Gain/Loss':>11}"
    )

    for gain in year_gains:
        print(format_detail_line(gain))

    for row in summarize_by_year(year_gains):
        print(format_detail_total(row))


def main():

    parser = argparse.ArgumentParser()
    parser.add_argument("--year")
    args = parser.parse_args()

    response = requests.get(api_url)
    response.raise_for_status()

    gains = response.json()["data"]

    if args.year:
        print_detail(gains, args.year)
    else:
        print_summary(gains)


if __name__ == "__main__":
    main()
