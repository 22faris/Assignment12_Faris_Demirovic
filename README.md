# Holiday Atlas

**Live application:** https://holiday-atlas-22faris.onrender.com/

[![CI](https://github.com/22faris/Assignment12_Faris_Demirovic/actions/workflows/ci.yml/badge.svg)](https://github.com/22faris/Assignment12_Faris_Demirovic/actions/workflows/ci.yml)

Explore public holidays in six European countries. The browser calls our PHP endpoint, which fetches data from Nager.Date and returns a compact JSON response.

## Run locally

Requires PHP 8.3 with URL streams enabled.

```sh
php -S localhost:8000 -t public
```

Open http://localhost:8000. The JSON endpoint is `/api/holidays.php?country=BA&year=2027`. The health endpoint is `/api/health.php`.

## Tests

```sh
php tests/run.php
```

The tests use hand-written API examples and cover sorting, incomplete records and missing local names. GitHub Actions runs them on pushes to main and pull requests.

## Docker

```sh
docker build -t holiday-atlas .
docker run --rm -p 8080:8080 holiday-atlas
```

Open http://localhost:8080. The server uses the PORT environment variable when provided. The health endpoint reports the deployed commit when supplied by Render or Railway.

## Red run (not deployed)

[Failed CI run](https://github.com/22faris/Assignment12_Faris_Demirovic/actions/runs/52986278936) intentionally changes an expected test value. Render kept commit 4942001 live, as confirmed by the health endpoint and deployment history. The following commit restores the test.
