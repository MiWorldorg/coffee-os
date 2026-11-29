# CoffeeOS

CoffeeOS is an open-source café and coffee-shop management application. It uses Laravel for server-side routing, authentication, authorization, validation, business logic, and persistence, with an integrated Svelte 5 and Tailwind CSS frontend.

## Stack

- PHP 8.2+ (Laravel 9 dependency currently declares PHP ^8.0.2)
- Laravel 9
- Svelte 5
- Tailwind CSS 3
- Vite 5
- MySQL for the intended production database

## Features in progress

- Dashboard overview
- Product catalog management
- Point of sale and order management
- Inventory levels and stock movements
- Sales analytics
- Business settings

This project is under active revival. See [the roadmap](docs/ROADMAP.md) for phase status and [the architecture notes](docs/ARCHITECTURE.md) for implementation decisions.

## Local development

1. Install PHP, Composer, Node.js 20, npm, and a supported database.
2. Clone the repository and install dependencies:

   ```bash
   composer install
   npm install
   ```

3. Configure the environment:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Set the database connection and credentials in `.env`, then run migrations:

   ```bash
   php artisan migrate
   ```

5. Start the Laravel server and Vite development server in separate terminals:

   ```bash
   php artisan serve
   npm run dev
   ```

6. Sign in with an account authorized by the application's existing admin middleware. The integrated Svelte workspace is available at `/admin` after signing in with an authorized admin account.

## Production build

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Configure the web server document root to Laravel's `public/` directory. Set `APP_ENV=production` and `APP_DEBUG=false`; configure a secure application key, database credentials, HTTPS, persistent storage, and scheduled backups before deployment.

## Verification

GitHub Actions runs the frontend production build, Composer validation, PHP syntax checks, Laravel route registration, database migrations against SQLite, and the existing automated tests. MySQL-specific staging verification and full POS, inventory, authorization, and browser end-to-end checks remain release sign-off items.

## License

MIT. See [LICENSE](LICENSE) if present in this repository.
