# WorkSuite / I3E shell integration

This repository runs HR on the **same Docker pattern as I3E** (MySQL, Redis, nginx, php-fpm, scheduler) with **`hr_*` container names**. The Laravel code under `app/` is the HR API and a lightweight Blade UI until WorkSuite is installed.

To match I3E’s licensed WorkSuite UI, settings, and modules **without merging Git repos**:

1. Copy your licensed WorkSuite application tree from your I3E checkout (or installer) into `app/`, preserving HR migrations, seeders, and `Modules/HrWorkforce` when you add that module.
2. Keep `docker-compose.yml` service names (`mysql`, `app`, `nginx`, `redis`, `scheduler`) and container names (`hr_mysql`, `hr_app`, etc.).
3. Run `docker compose up --build -d` and open http://localhost.
4. Apply WorkSuite `.env` keys (APP_KEY, mail, storage) per your I3E runbook; HR database defaults are in `app/.env.example`.

Until WorkSuite is copied in, use **admin / admin123** on http://localhost/login for the Blade dashboard and `/api/*` for JSON clients.