# CoffeeOS local development with Docker

Docker provides a project-isolated PHP runtime so CoffeeOS does not change or depend on the PHP version installed on the host. The Compose stack uses PHP 8.3, MySQL 8, and Node.js 20.

## Requirements

- Docker Engine or Docker Desktop with Docker Compose v2.
- Git.

No host PHP, Composer, Node.js, npm, or MySQL installation is required for this workflow.

## First-time setup

Run these commands from the repository root.

1. Copy the example environment file:

   ```bash
   cp .env.example .env
   ```

2. Build the PHP image:

   ```bash
   docker compose build app
   ```

3. Confirm the isolated PHP version:

   ```bash
   docker compose run --rm --no-deps app php -v
   ```

   The container uses PHP 8.3. Your host PHP installation is not changed.

4. Install PHP dependencies inside the container:

   ```bash
   docker compose run --rm --no-deps app composer install
   ```

   Composer dependencies are stored in a named Docker volume, not in a host PHP environment.

5. Generate the Laravel application key:

   ```bash
   docker compose run --rm --no-deps app php artisan key:generate
   ```

6. Install frontend dependencies in the Node 20 container:

   ```bash
   docker compose run --rm frontend npm ci
   ```

7. Start the database and wait for its health check:

   ```bash
   docker compose up -d db
   docker compose ps
   ```

8. Run database migrations and create the public storage link:

   ```bash
   docker compose run --rm app php artisan migrate
   docker compose run --rm app php artisan storage:link
   ```

9. Start the application and Vite development server:

   ```bash
   docker compose up -d app frontend
   ```

10. Open [http://localhost:8000](http://localhost:8000). The authenticated CoffeeOS workspace is at [http://localhost:8000/admin](http://localhost:8000/admin).

## Daily commands

Start the stack:

```bash
docker compose up -d
```

Follow application logs:

```bash
docker compose logs -f app frontend
```

Run Artisan commands:

```bash
docker compose exec app php artisan route:list
docker compose exec app php artisan migrate
docker compose exec app php artisan optimize:clear
```

Build production frontend assets:

```bash
docker compose run --rm frontend npm run build
```

Stop containers without deleting database data:

```bash
docker compose down
```

## Database connection

Inside Compose, Laravel connects to MySQL at hostname `db`, port `3306`. From the host machine, the database is exposed at `127.0.0.1:3307`.

The default credentials in `compose.yaml` are for local development only. Do not reuse them outside a disposable local environment.

## Persistence and reset

MySQL data, Composer dependencies, and Node dependencies are stored in named Docker volumes. Stopping containers does not remove these volumes.

To remove the local database and dependency volumes and start over:

```bash
docker compose down -v
```

**Warning:** `docker compose down -v` permanently deletes the CoffeeOS local database and the named dependency volumes.

## Authentication note

The Svelte workspace is protected by the existing `auth` and `admin` middleware. A fresh database may not contain an administrator account. Use the application's existing account creation/admin process; this Docker setup does not create or bypass an admin user.
