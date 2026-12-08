# Kam na dovolenku?

A Slovak-language trip planner built with Laravel, Blade and SQLite. Filter destinations by month, activity and flight time from Vienna, then compare two destinations side by side. Each destination includes monthly climate averages. A separate page summarizes search activity.

## Destination comparison

![Barcelona and Dubai compared side by side for a July trip](docs/screenshots/comparison.jpg)

## Run locally

```sh
docker compose up --build -d
```

Open [localhost:8102](http://127.0.0.1:8102/). On first start, the app generates an application key, runs migrations and seeds SQLite with the built-in destination catalogue. The named volume stores the database and application key across restarts. Stop the app with `docker compose down`.

## Try the demo

1. Select **Júl**, enter **8** days and choose **More a pláž**.
2. Run the search and select two destinations to compare.
3. Open a destination detail, then check **Štatistiky** in the navigation.

When you provide both travel dates, the app calculates the duration including the first and last day. Recommendations use the climate averages for the month in which the trip starts.

## Data and external services

- Destination and monthly temperature data come from the Laravel seeders in `database/seeders/`.
- Live weather is optional. Define `OPENWEATHERMAP_API_KEY` in a local `.env` and recreate the container to enable it. Monthly climate data remain available when live weather is unavailable.
- The app tries Frankfurter for currency rates and falls back to ExchangeRate API. If both services are unavailable, the rest of the destination page still renders.
- The interface loads Bootstrap, icons and flags from external services. Search preferences and pseudonymous visit counts are recorded in the local statistics database.

The Docker setup uses PHP 8.4 and the Laravel development server for local review. Set `TRAVEL_PORT` to change the host port.
