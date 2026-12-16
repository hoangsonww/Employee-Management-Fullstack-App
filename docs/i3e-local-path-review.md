# Reviewing your local I3E install (`/Users/xmdev`)

Cloud agents run on a remote VM. They **cannot** read paths on your Mac such as `/Users/xmdev` unless that folder is the **opened workspace** in Cursor Desktop or you copy/upload files into the project.

Use one of the approaches below so we can align HR with your real I3E setup.

## 1. Open I3E in Cursor (best for full review)

1. In Cursor, **File → Open Folder** and select your I3E root (often something like `/Users/xmdev/I3E` or `/Users/xmdev/Bowler-Plastics-I3E`, not only `/Users/xmdev`).
2. Ask the agent to review `docker-compose.yml`, `nginx/`, `app/`, and `setup/`.
3. Compare side by side with this repo’s `docker-compose.yml` and `app/`.

## 2. Export a quick manifest (paste in chat)

On your Mac, from Terminal:

```bash
I3E_ROOT="/Users/xmdev"   # change to the folder that contains docker-compose.yml

find "$I3E_ROOT" -maxdepth 4 \( -name docker-compose.yml -o -name Dockerfile -o -path '*/nginx/*.conf' \) 2>/dev/null

ls -la "$I3E_ROOT"
ls -la "$I3E_ROOT/app" 2>/dev/null | head -30
ls -la "$I3E_ROOT/Modules" 2>/dev/null || ls -la "$I3E_ROOT/app/Modules" 2>/dev/null
```

Paste the output into chat. That is enough to verify compose service names, PHP version, and module layout.

## 3. Files that matter most (I3E → HR mapping)

| I3E (typical) | HR repo (after PR #2 on `master`) |
|---------------|-----------------------------------|
| `docker-compose.yml` (`bop_*` containers) | `docker-compose.yml` (`hr_*` containers) |
| `nginx/default.conf` → `bop_app:9000` | `nginx/default.conf` → `hr_app:9000` |
| `app/` WorkSuite monolith | `app/` — HR Laravel today; overlay WorkSuite here |
| `app/Modules/*` custom modules | Target: `app/Modules/HrWorkforce/` |
| `setup/` installer scripts | Copy/adapt into `setup/` when you install WorkSuite here |
| MySQL `bop_dev` | MySQL `hr_dev` |
| http://localhost | http://localhost |

Container **names** differ by design (`hr_*` vs `bop_*`). Service names on the Docker network (`mysql`, `app`, `redis`) should stay the same pattern so nginx and `.env` match I3E.

## 4. Safe copy plan (second WorkSuite instance for HR)

Do **not** replace your BOP database. For this HR repo only:

1. Copy **structure** (compose, nginx, Dockerfile, `startup.sh` / entrypoint) from I3E.
2. Run WorkSuite install into **this** repo’s `app/` with **new** DB `hr_dev` (already in our compose).
3. Merge **HR migrations/seeders** and API routes after WorkSuite is bootstrapped (or add `Modules/HrWorkforce`).
4. Confirm your Envato/Froiden license allows a **second** deployment.

See [worksuite-integration.md](worksuite-integration.md).

## 5. What to send if something fails locally

After `docker compose up` in **this** HR repo:

```bash
docker compose ps
docker logs hr_app --tail 80
docker logs hr_nginx --tail 40
```

Paste those logs so we can match I3E’s php-fpm/nginx behaviour on your machine.