import requests
from tabulate import tabulate

GREEN = '\033[32m'
RED = '\033[31m'
RESET = '\033[0m'

api_url = 'http://nginx/api/realized_gains'

def coloured(amount):
    colour = RED if amount.split()[-1].startswith('-') else GREEN
    return f"{colour}{amount}{RESET}"


def main():

    response = requests.get(api_url)

    print(f"Status: {response.status_code}")

    response.raise_for_status()

    payload = response.json()
    realized_gains = payload['data']
    summary = payload['summary']

    if not realized_gains:
        print("No realized gains found.")
    else:

        rows = []

        for gain in realized_gains:
            rows.append([
                gain["security_number"],
                gain["symbol"],
                gain["description"],
                gain["realization_date"],
                gain["position_type"],
                gain["realization_source"],
                gain["base_quantity"],
                gain["trade_quantity"],
                gain["unit_type"],
                gain["cost"],
                gain["proceeds"],
                coloured(gain["gain_or_loss"]),
            ])

        rows.append(
            ["Total"] + [""] * 10 + [coloured(summary["total_gain_or_loss"])]
        )

        print(
            tabulate(
                rows,
                headers=[
                    "Security",
                    "Symbol",
                    "Description",
                    "Realization Date",
                    "Position",
                    "Source",
                    "Base Qty",
                    "Trade Qty",
                    "Unit Type",
                    "Cost",
                    "Proceeds",
                    "Gain/Loss",
                ],
                tablefmt="grid",
            )
        )

        print(f"\n{len(realized_gains)} realized gains listed.")


if __name__ == "__main__":
    main()
