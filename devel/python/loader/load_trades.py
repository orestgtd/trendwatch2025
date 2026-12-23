import argparse
import pandas as pd
import requests
import sys

API_URL = "http://nginx/api/trades/import"
ACTIONS_API_URL = "http://nginx/api/corporate_actions/import"
VALID_TRADE_ACTIONS = ["BUY", "SELL"]

EXPECTED_COLUMNS = [
    "transaction_date",
    "security_number",
    "symbol",
    "trade_number",
    "trade_action",
    "position_effect",
    "description",
    "trade_quantity",
    "unit_type",
    "unit_price",
    "commission",
    "us_tax",
    "net_transaction_amount",
    "expiration_date",
]


def validate_headers(df):

    actual_columns = list(df.columns)

    missing_columns = [
        column
        for column in EXPECTED_COLUMNS
        if column not in df.columns
    ]

    if missing_columns:
        raise ValueError(
            "Invalid CSV headers.\n"
            f"Expected: {EXPECTED_COLUMNS}\n"
            f"Actual:   {actual_columns}\n"
            f"Missing:  {missing_columns}"
        )


def validate_row(row):

    errors = []

    if row["trade_action"] not in VALID_TRADE_ACTIONS:
        errors.append(
            f"Invalid trade action: {row['trade_action']}"
        )

    if row["trade_quantity"] <= 0:
        errors.append(
            f"Invalid quantity: {row['trade_quantity']}"
        )

    return errors


def build_payload(row):

    payload = {
        "row_id": row["Row ID"],
        "transaction_date": row["transaction_date"].strftime("%Y-%m-%d"),
        "security_number": row["security_number"],
        "symbol": row["symbol"],
        "description": row["description"],
        "trade_number": row["trade_number"],
        "trade_action": row["trade_action"],
        "position_effect": row["position_effect"],
        "trade_quantity": row["trade_quantity"],
        "unit_type": row["unit_type"],
        "unit_price": row["unit_price"],
        "commission": row["commission"],
        "us_tax": row["us_tax"],
        "expiration_date": (
            row["expiration_date"].strftime("%Y-%m-%d")
            if pd.notnull(row["expiration_date"])
            else None
        ),
    }

    assigned_option = row.get("assigned_option")
    if pd.notnull(assigned_option) and assigned_option.strip():
        payload["assigned_option"] = assigned_option.strip()

    return payload


def build_action_payload(row):

    return {
        "row_id": row["Row ID"],
        "action_date": row["action_date"].strftime("%Y-%m-%d"),
        "action_type": row["action_type"],
        "symbol": row["symbol"],
        "from_security_number": row["from_security_number"],
        "from_quantity": row["from_quantity"],
        "to_security_number": row["to_security_number"],
        "to_quantity": row["to_quantity"],
        "to_description": row["to_description"],
        "amount": row["amount"],
    }


def generate_payloads(df):

    for index, row in df.iterrows():

        errors = validate_row(row)

        if errors:
            df.at[index, "preflight_error"] = "; ".join(errors)
            continue

        yield build_payload(row)


def read_actions(path):

    actions = pd.read_csv(
        path,
        dtype={"from_security_number": str, "to_security_number": str, "amount": str},
    )

    actions["Row ID"] = range(1, len(actions) + 1)
    actions["action_date"] = pd.to_datetime(actions["action_date"])

    return [build_action_payload(row) for _, row in actions.iterrows()]


def merge_by_date(trades, actions):

    items = (
        [("action", action) for action in actions]
        + [("trade", trade) for trade in trades]
    )

    return sorted(items, key=item_order)


def item_order(item):

    kind, payload = item

    if kind == "action":
        return (payload["action_date"], 0)

    return (payload["transaction_date"], 1)


def format_line(payload, status_code):

    trade = (
        f"{payload['row_id']:>5}  "
        f"{payload['transaction_date']}  "
        f"{payload['trade_number']}  "
        f"{payload['symbol']:<5} "
        f"{payload['trade_action']:<4} "
        f"{payload['position_effect']:<5} "
        f"{payload['trade_quantity']:>5} "
        f"{payload['unit_type']:<9} "
        f"@ {payload['unit_price']:>8}"
    )

    result = "ok" if 200 <= status_code < 300 else str(status_code)

    return f"{trade}  {result}"


def format_action_line(payload, status_code):

    action = (
        f"{row_label('action', payload):>5}  "
        f"{payload['action_date']}  "
        f"{payload['symbol']}  "
        f"{payload['action_type']}  "
        f"{payload['from_quantity']} {payload['from_security_number']} -> "
        f"{payload['to_quantity']} {payload['to_security_number']}"
    )

    result = "ok" if 200 <= status_code < 300 else str(status_code)

    return f"{action}  {result}"


def url_for(kind):

    return ACTIONS_API_URL if kind == "action" else API_URL


def line_for(kind, payload, status_code):

    if kind == "action":
        return format_action_line(payload, status_code)

    return format_line(payload, status_code)


def row_label(kind, payload):

    prefix = "A" if kind == "action" else ""

    return f"{prefix}{payload['row_id']}"


def error_message(response):

    try:
        body = response.json()
    except ValueError:
        return response.text

    return body.get("error") or body.get("message") or response.text


def submit_all(items, post):

    for kind, payload in items:

        response = post(
            url_for(kind),
            json=payload,
            headers={"Accept": "application/json"},
        )

        accepted = 200 <= response.status_code < 300

        print(line_for(kind, payload, response.status_code))

        if not accepted:
            print(f"       {error_message(response)}")
            print(f"Load stopped at row {row_label(kind, payload)}.")
            return False

    return True


def main():

    parser = argparse.ArgumentParser()
    parser.add_argument("--file", required=True)
    parser.add_argument("--actions")
    args = parser.parse_args()

    df = pd.read_csv(
        args.file,
        dtype={"trade_number": str, "security_number": str, "assigned_option": str}
    )

    validate_headers(df)

    df["Row ID"] = range(1, len(df) + 1)
    df["preflight_error"] = ""

    df["transaction_date"] = pd.to_datetime(
        df["transaction_date"]
    )

    df["expiration_date"] = pd.to_datetime(
        df["expiration_date"]
    )

    df["commission"] = df["commission"].fillna(0)
    df["us_tax"] = df["us_tax"].fillna(0)

    trades = list(generate_payloads(df))
    actions = read_actions(args.actions) if args.actions else []

    items = merge_by_date(trades, actions)

    if not submit_all(items, requests.post):
        sys.exit(1)


if __name__ == "__main__":
    main()
