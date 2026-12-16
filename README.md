# HR Workforce Application

Laravel monolith under **`app/`**, served by **nginx + php-fpm** on port **80**, with **MySQL 8** and **Redis** — the same runtime pattern as [I3E](https://github.com/Bowler-Plastics/I3E), using **`hr_*` Docker container names**.

The legacy React + Postgres stack (`frontend/`, `api/` in older branches) is **not** started by the root `docker-compose.yml` anymore.

## Quick start (Docker)

From the repository root:

```bash
docker compose up --build -d
```

First boot runs migrations and seed data inside **`hr_app`**.

| Service | URL / access |
| -------- | ------------- |
| Web UI | http://localhost (login → dashboard) |
| JSON API | http://localhost/api/… |
| Health | http://localhost/up |
| MySQL | `localhost:3306`, database `hr_dev`, user `hr_user` / `hr_password` |

### Default login

- **Username:** `admin`
- **Password:** `admin123`

Optional supervisor account: `supervisor` / `supervisor123` (scoped to Site C).

### Shell into the app container (I3E-style)

```bash
docker exec -it hr_app bash
```

## Compose services

| Service | Container name | Role |
| -------- | ---------------- | ---- |
| `mysql` | `hr_mysql` | MySQL 8 |
| `redis` | `hr_redis` | Cache, sessions, queues |
| `app` | `hr_app` | PHP 8.3-FPM, migrations on start |
| `nginx` | `hr_nginx` | HTTP :80 → `public/` |
| `scheduler` | `hr_scheduler` | `php artisan schedule:run` every minute |

All services share the default Compose bridge network. The app reaches MySQL at hostname **`mysql`** and Redis at **`redis`**.

## WorkSuite / full I3E UI

Licensed WorkSuite is not vendored in this repo. See [docs/worksuite-integration.md](docs/worksuite-integration.md) to overlay WorkSuite from your I3E install while keeping HR data and Docker naming.

## API overview

- `POST /api/login`, `POST /api/register`, `POST /api/logout`, `GET /api/me`
- `GET /api/dashboard`, `/api/sites`, `/api/employees`, `/api/shift-types`, `/api/crews`, `/api/rotation-patterns`
- `GET /api/roster?from=&to=`, `GET /api/transport?date=`
- `GET /api/exports/roster?from=&to=&format=pdf|xlsx`

Timezone: **Africa/Johannesburg**. Roster exports are capped at **92 days**.

## Legacy Spring Boot

The factory demo under `backend/` is not part of Compose.

## Stop

```bash
docker compose down
```

Remove MySQL data: `docker compose down -v`.