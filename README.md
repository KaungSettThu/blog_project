# Blog Project

Laravel 12 blog with a LaraDashboard 1.4.8 inspired admin UI and Laravel Horizon queue monitoring. Public blog, login and registration pages keep their Bootstrap layout. Admin pages use their own Tailwind 4 / Alpine.js bundle, with local Outfit fonts, responsive navigation, dark mode, image previews and validation messages.

## Local setup

Requirements: PHP 8.2+ with `pcntl`, `posix`, PDO MySQL and PDO SQLite (tests); Composer; Node.js 20+; MySQL; and a running Redis server. Predis is included, so the PHP Redis extension is optional. Horizon runs on Linux/macOS or WSL, not native Windows.

```bash
cd /home/lenovo/trainning/blog_project
composer install
npm ci
# Only when .env does not already exist:
cp -n .env.example .env
# Only for a new installation with an empty APP_KEY:
php artisan key:generate
```

Configure your existing MySQL database and credentials in `.env`. The example uses `DB_DATABASE=blog_project`. Keep these queue settings:

```dotenv
APP_ENV=local
QUEUE_CONNECTION=redis
REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=null
REDIS_PREFIX=blog_project_database_
REDIS_QUEUE=default
REDIS_QUEUE_RETRY_AFTER=90
HORIZON_PREFIX=blog_project_horizon:
MAIL_MAILER=log
```

Use different Redis and Horizon prefixes for each installation/environment sharing a Redis server. `MAIL_MAILER=log` writes subscriber email to `storage/logs/laravel.log`; set SMTP credentials separately when you want real delivery.

```bash
redis-cli ping                         # Expected: PONG
php artisan config:clear
php artisan migrate                    # Preserves existing records
php artisan storage:link
php artisan db:seed --class=DemoSeeder  # Local/testing only; safe to repeat
npm run build
composer dev
```

`composer dev` starts the web server, Vite, Horizon, logs and the scheduler. Open:

- Website: <http://127.0.0.1:8000/>
- Login: <http://127.0.0.1:8000/login>
- Admin: <http://127.0.0.1:8000/admin/index>
- Queue monitor: <http://127.0.0.1:8000/horizon>

Demo account: **admin@blog.test / password**. The seeder creates three sample blogs and categories. It does not reset existing passwords, overwrite edited stories, elevate existing regular users or run in production. Use this account only in local/testing environments.

For a separate SQLite demo, create an empty SQLite file and set `DB_CONNECTION=sqlite` and `DB_DATABASE` to its absolute path in your local `.env`, then run the same migration/seeding commands. The committed `.env.example` keeps the MySQL configuration.

## Queue commands and expected results

Horizon processes `redis/default`, including existing subscriber mail. Each worker allows three attempts with a three-second backoff, a 60-second timeout, and a 90-second retry-after window. The dashboard and its API require an authenticated admin in **every** environment, including local.

Run these commands in another terminal while `composer dev` is running:

```bash
php artisan horizon:status                # Horizon is running
php artisan queue:demo --count=5           # Five jobs appear under Completed Jobs
php artisan queue:demo --count=1 --delay=10 # Pending, then completed after the delay
php artisan queue:demo --count=1 --fail     # Failed Jobs after three attempts
php artisan queue:failed                  # Lists failed job UUIDs
php artisan queue:retry <job-uuid>         # Requeues that failed job
php artisan horizon:snapshot              # Stores a metrics snapshot immediately
php artisan schedule:list                # horizon:snapshot runs every five minutes
```

`queue:demo` sends log-only jobs; it never sends email. Each invocation prints a run UUID. Use the `queue-demo`, `run:<uuid>`, `demo:success` and `demo:failure` tags in Horizon to identify a run. Valid values are `--count=1..100` and `--delay=0..3600`; defaults are five jobs and no delay. Invalid options return exit code 2. Dispatch failures return exit code 1 and report how many jobs were submitted.

**`--fail` deliberately fails every attempt, including manual retries.** This verifies the failed-job/retry workflow; run a new command without `--fail` to see successful jobs. Recent/completed jobs are retained in Horizon for 60 minutes; failures are retained for seven days.

To run processes separately instead of `composer dev`, use separate terminals:

```bash
php artisan serve
npm run dev
php artisan horizon
php artisan schedule:work
```

Do not run a second `queue:listen` / `queue:work` process on the same Redis queue alongside Horizon. After changing PHP job/configuration code, restart the local Horizon process. If switching an existing installation from database queues, finish its pending database jobs with `php artisan queue:work database --stop-when-empty` before switching; Horizon does not import database queue records.

To try subscriber mail, register two regular users, subscribe both to the same blog, and comment as one of them. Only the other subscriber receives queued mail. With the default log mailer, inspect `storage/logs/laravel.log` after Horizon completes the job.

## Automated tests

```bash
php artisan test
# Or clear cached config and run the suite:
composer test
# Focused suites:
php artisan test --filter=AdminBlogTest
php artisan test --filter=HorizonAccessTest
php artisan test --filter=QueueDemoTest
php artisan test --filter=SubscriberQueueTest
npm run build
```

Tests use the committed `.env.testing`, an isolated SQLite `:memory:` database, fake mail/queue dispatch, and mocked Horizon repositories. No running MySQL, Redis, SMTP or Vite server is required. `php artisan config:clear` before testing if you previously cached configuration.

Coverage includes admin/guest/member authorization, blog create/update/delete and uploads, duplicate slugs, pagination and empty states, public layout isolation, authentication, idempotent demo seeding, Horizon UI/API authorization in local and production, demo command validation/success/failure, and subscriber recipient selection.

Browser checks: inspect admin list/create/edit at desktop and mobile widths; toggle dark mode and reload; open/close/collapse navigation; preview an image; submit invalid and valid forms; cancel/confirm delete; verify the public UI retains Bootstrap; open Horizon and inspect completed/failed jobs and metrics.

## Implementation notes

- Existing route names and URLs are retained. Blog deletion now requires `DELETE /admin/blogs/{slug}/destroy`, with CSRF protection; GET returns 405.
- Admin-only assets are `resources/css/admin.css` and `resources/js/admin.js`. Public shared components and their Bootstrap pagination remain separate.
- LaraDashboard theme/sidebar styles are adapted under `resources/css/admin/`. The original MIT notice is included in `licenses/LaraDashboard-MIT.txt`. The donor project's CMS, React and Livewire backends are not installed.
- Framework dependencies remain on Laravel 12. Composer resolves dependencies against PHP 8.2 for compatibility; lock files provide reproducible installs.
- Horizon setup is committed; `horizon:install` is not needed on every checkout. Production deployment/process supervision is outside this change.
