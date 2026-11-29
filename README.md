# CoffeeOS

CoffeeOS is an open-source café and coffee-shop management application. It uses Laravel for server-side routing, authentication, authorization, validation, business logic, and persistence, with an integrated Svelte 5 and Tailwind CSS frontend.

## Stack

- PHP 8.3 runtime (Docker development environment)
- Laravel 9
- Svelte 5
- Tailwind CSS 3
- Vite 5
- MySQL 8 for local development and intended production database

## Features in progress

- Dashboard overview
- Product catalog management
- Point of sale and order management
- Inventory levels and stock movements
- Sales analytics
- Business settings

This project is under active revival. See [the roadmap](docs/ROADMAP.md) for phase status and [the architecture notes](docs/ARCHITECTURE.md) for implementation decisions.

## Local development with Docker (recommended)

Docker keeps the PHP version isolated from other projects on your machine. You do not need to install or switch your host PHP, Composer, Node.js, npm, or MySQL versions.

Requirements: Docker Engine or Docker Desktop with Docker Compose v2.

1. Clone the repository and enter the project directory.
2. Create the local environment file:

   ```bash
   cp .env.example .env
   ```

3. Build the PHP 8.3 container:

   ```bash
   docker compose build app
   ```

4. Install PHP dependencies and generate the Laravel key:

   ```bash
   docker compose run --rm --no-deps app composer install
   docker compose run --rm --no-deps app php artisan key:generate
   ```

5. Install frontend dependencies with Node.js 20:

   ```bash
   docker compose run --rm frontend npm ci
   ```

6. Start MySQL, then run migrations and create the public storage link:

   ```bash
   docker compose up -d db
   docker compose run --rm app php artisan migrate
   docker compose run --rm app php artisan storage:link
   ```

7. Start Laravel and Vite:

   ```bash
   docker compose up -d app frontend
   ```

8. Open [http://localhost:8000](http://localhost:8000). The authenticated Svelte workspace is available at [http://localhost:8000/admin](http://localhost:8000/admin).

See [the complete Docker setup guide](docs/DOCKER-SETUP.md) for troubleshooting, daily commands, database connection details, and volume management.

## Local development without Docker

If you already maintain a compatible PHP/Composer/Node/MySQL environment, you can use the native workflow:

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
# Configure DB_* values in .env, then:
php artisan migrate
php artisan storage:link
npm run dev
# In another terminal:
php artisan serve
```

Use a PHP version compatible with the locked Composer dependencies. The Docker workflow is recommended when your host PHP is newer or shared with other projects.

## Production build

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Configure the web server document root to Laravel's `public/` directory. Set `APP_ENV=production` and `APP_DEBUG=false`; configure a secure application key, database credentials, HTTPS, persistent storage, and scheduled backups before deployment.

## Verification

GitHub Actions runs the frontend production build, Composer validation, PHP syntax checks, Laravel route registration, database migrations against SQLite, and the existing automated tests. The Docker setup is committed as local-development configuration; it still needs a first-run validation on a developer machine. MySQL-specific staging verification and full POS, inventory, authorization, and browser end-to-end checks remain release sign-off items.

## License

MIT. See [LICENSE](LICENSE) if present in this repository.
