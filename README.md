# christianbrown Database ORM

[![CI](https://github.com/christianjbrown/christianbrown-database-orm-php/actions/workflows/ci.yml/badge.svg)](https://github.com/christianjbrown/christianbrown-database-orm-php/actions/workflows/ci.yml) [![License](https://img.shields.io/github/license/christianjbrown/christianbrown-database-orm-php)](https://github.com/christianjbrown/christianbrown-database-orm-php/blob/main/LICENSE) [![PHP](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2Fchristianjbrown%2Fchristianbrown-database-orm-php%2Fmain%2Fcomposer.json&query=%24.require.php&label=php&color=777BB4)](https://github.com/christianjbrown/christianbrown-database-orm-php/blob/main/composer.json)

Shared Doctrine ORM plumbing for the personal `christianbrown` schema on the shared Cloud SQL (MySQL)
instance. It is consumed by the christianbrown Google Cloud Run functions so the entity mapping, the
`EntityManager` bootstrap, and the climate-write logic live in one place instead of being copied between
services.

## What lives here

- **`src/Entity/`** — the entities, using PHP 8 attributes:
  - `RefreshToken` — the rotating OAuth token key-value row (`refresh_tokens`), used by
    `cloud-run-function-smartthings-climate`.
  - `SmartThingsClimate` (`smartthings_climate`) and `MetOfficeWeather` (`met_office_weather`) — the
    append-only climate history tables (`recorded_at`, `temperature`, `humidity`), written every time
    a request reaches the origin of each function. A future `historical-climate-data` function reads
    these to return per-hour / per-day min & max over a time range.
  - `SmartThingsSensor` (`smartthings_sensors`) - the latest temperature and humidity each SmartThings
    sensor reported, with when, plus its label and room. One row per sensor, overwritten as new
    readings come in.
  - `MetOfficeCurrentWeather` (`met_office_current`) - the latest Met Office weather as one JSON
    payload, with when it was fetched. The weather poller overwrites its one row on every run, and the
    smart home reader serves the payload as it is.
- **`src/EntityManagerFactory.php`** — builds a Doctrine `EntityManager` from a DSN string (with a short
  connect timeout so a database outage cannot hang a request).
- **`src/ClimateMeasurementRecorder.php`** — the shared write: `persist()` + `flush()` a
  climate-reading entity. Callers wrap it in their own `try/catch` so a write failure never disturbs the
  HTTP response.
- **`src/ClimateHistoryReader.php`** - per-day / per-hour min and max temperature and humidity over a
  range. Build it with `ClimateHistoryReaderFactory::create(new DbalClimateQueryRunner($connection))`;
  the reader itself takes a query runner, a table-name validator, a row normaliser and a map of query
  builders keyed by resolution, so a new resolution is a new `ClimateQueryBuilderInterface` class.
- **`src/SmartThingsSensorReader.php`** - finds one sensor by device id
  (`SmartThingsSensorFinderInterface`) or lists them all (`SmartThingsSensorListerInterface`).
- **`src/SmartThingsSensorRecorder.php`** - saves a batch of sensors in one flush. Like the climate
  recorder, it does not catch.
- **`src/MetOfficeCurrentWeatherRecorder.php`** - overwrites the current-weather row, creating it the
  first time. It does not catch either.

## Consuming it

This package is deliberately not published on Packagist: it maps one private schema and is only meant
for the christianbrown Cloud Run functions. Add a `dev-main` requirement plus a GitHub VCS `repositories`
entry pointing at it. The repository is public, so Composer needs no authentication to fetch it, and its
`christianjbrown/key-value-store` dependency comes from Packagist:

```json
"require": { "christianjbrown/christianbrown-database-orm": "dev-main" },
"repositories": [
    { "type": "github", "url": "https://github.com/christianjbrown/christianbrown-database-orm-php.git" }
]
```

Credentials reach the function as a DSN environment variable, e.g.

```
mysql://user:password@localhost/schema?unix_socket=/tmp/cloudsql/project:region:instance&driver=pdo_mysql
```

## Schema management

Schema is managed here with the Doctrine schema tool via the root `doctrine` console entry point.

**The `christianbrown` schema is shared with other personal projects, so never run
`orm:schema-tool:update --complete --force` against it** — that would drop tables this package does not
model. Use `composer db-update-dry-run` (`--dump-sql`, additive) to review the DDL, then apply it
out-of-band (Cloud SQL client over the proxy), the same way `refresh_tokens` is managed.
