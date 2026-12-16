# Cursor IDE: I3E parity prompt (copy-paste)

Use this in **Cursor Desktop** after you open **both** folders (two windows) or a parent folder that contains I3E and the HR repo.

## Step 1 — Open workspaces

```bash
# HR (after merge of PR #2)
git clone https://github.com/xolani-b/Employee-Management-Fullstack-App.git
cursor ~/Employee-Management-Fullstack-App

# I3E — use YOUR real path (folder that contains docker-compose.yml)
cursor /Users/xmdev/PATH-TO-I3E
```

Replace `PATH-TO-I3E` with the subdirectory under `/Users/xmdev` where `docker-compose.yml` lives.

## Step 2 — Optional: manifest on your Mac

Run in Terminal and keep the output handy (you can @-attach files in Cursor instead):

```bash
I3E="/Users/xmdev/PATH-TO-I3E"
HR="$HOME/Employee-Management-Fullstack-App"

echo "=== I3E compose ===" && head -100 "$I3E/docker-compose.yml"
echo "=== I3E nginx ===" && cat "$I3E/nginx/default.conf" 2>/dev/null || cat "$I3E/docker/nginx/default.conf" 2>/dev/null
echo "=== I3E app Dockerfile ===" && head -80 "$I3E/app/Dockerfile" 2>/dev/null
echo "=== I3E Modules ===" && ls -la "$I3E/app/Modules" 2>/dev/null
echo "=== HR compose ===" && head -100 "$HR/docker-compose.yml"
```

## Step 3 — Master prompt (paste into Cursor Agent)

```text
You have access to my local filesystem.

## Goals
1. Review my I3E (BOP / WorkSuite) project at: /Users/xmdev/PATH-TO-I3E
2. Review the HR repo at: ~/Employee-Management-Fullstack-App (master branch)
3. Produce a concrete parity plan and implementation steps so HR matches I3E for:
   - Docker runtime (nginx, php-fpm, MySQL, Redis, scheduler) — HR must use hr_* container names, not bop_*
   - Database (MySQL schema patterns, Redis for cache/session/queue)
   - UI/UX (WorkSuite login, layout, settings, menus, DataTables — NOT the old React SPA)
   - How modules/features are configured under app/Modules/

## Constraints
- Keep HR as its own Git repo (do not merge repos with I3E).
- Do not commit licensed WorkSuite source to public GitHub; tell me what to copy locally vs .gitignore.
- Preserve approved HR business rules: roster, sites, crews, transport, exports, Africa/Johannesburg, 92-day export cap, roles (admin/supervisor/etc.).
- HR is already on I3E-style compose on master (app/, nginx/, hr_mysql, hr_app, etc.) — diff against my real I3E install.

## What to deliver
1. Side-by-side table: I3E file/path vs HR file/path (compose, nginx, Dockerfile, entrypoint/startup, .env.example, Modules).
2. List of gaps (missing WorkSuite install, missing modules, env keys, permissions).
3. Ordered steps: what I copy from I3E into HR app/, what I re-run from setup/, and what you will implement as Modules/HrWorkforce.
4. Exact docker compose commands and URLs to verify (http://localhost, login, settings).
5. Start implementing the highest-impact gaps in the HR repo unless blocked by license — then document the blocker.

Read files yourself; do not guess. Ask me only if PATH-TO-I3E is wrong or WorkSuite is not under app/.
```

Replace `PATH-TO-I3E` everywhere before sending.

## Shorter follow-up prompts

**After first analysis:**

```text
Implement Phase 1 from your parity plan: align HR docker-compose.yml, nginx/default.conf, and app/Dockerfile + entrypoint with my I3E folder. Keep hr_* names. Run docker compose and fix errors until http://localhost loads.
```

**UI / WorkSuite:**

```text
Using my I3E app/ as reference, document exactly which WorkSuite directories and setup/ scripts I must copy into HR app/ for identical login and settings. Then scaffold Modules/HrWorkforce with menus matching I3E module patterns.
```

**Database:**

```text
Compare I3E .env and MySQL usage with HR hr_dev. List migration/order differences. Convert any remaining HR Postgres assumptions to MySQL and match I3E session/cache/queue drivers.
```