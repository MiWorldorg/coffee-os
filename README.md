# CoffeeOS

CoffeeOS is an open-source café and coffee-shop management application. It uses Laravel for server-side routing, authentication, authorization, validation, business logic, and persistence, with an integrated Svelte 5 and Tailwind CSS frontend.

## Stack

- PHP 8.3 runtime (Docker development environment)
- Laravel 9
- Svelte 5
- Tailwind CSS 3
- Vite 5
- MySQL 8 for local development and intended production database

## Features

- Dashboard overview
- Product catalog management
- Point of sale and order management
- Inventory levels and stock movements
- Sales analytics
- Business settings

This project is under active revival. See [the roadmap](docs/ROADMAP.md) for phase status and [the architecture notes](docs/ARCHITECTURE.md) for implementation decisions.

## Local development with Docker (recommended)

Docker is the standard local development environment. It isolates PHP 8.3, Composer, Node.js 20, and MySQL from tools installed for your other projects. Only Docker Engine/Desktop and Docker Compose v2 are required.

Clone the repository, enter its directory, and run:

```bash
./coffee setup
```

The CoffeeOS command runner will:
- Create `.env` from `.env.example` if needed.
- Build the project PHP 8.3 image.
- Install Composer dependencies in a persistent Docker volume.
- Generate an application key only when one is not already configured.
- Install npm dependencies using Node.js 20.
- Start MySQL and wait for its health check.
- Run database migrations and create the public storage link.
- Start Laravel and the Vite development server.

Open [http://localhost:8000](http://localhost:8000) to sign in; after authentication, CoffeeOS opens the admin dashboard at `/admin`. The Vite development server runs on port `5173` for frontend assets and redirects its root page to the application.

### Create the first administrator

A fresh installation does not include a default administrator or shared password. After `./coffee setup` has completed, run:

```bash
./coffee artisan coffeeos:make-admin
```

Follow the prompts to create an administrator. The command asks for a phone number and a password (minimum 12 characters); passwords are entered interactively and are never printed. Sign in at `http://localhost:8000/auth/loginForm` using that phone number and password. If the phone number already belongs to a non-admin account, the command requires explicit confirmation before promoting it.


### CoffeeOS command runner

Use `./coffee help` to see all commands.

| Command | Description |
|---|---|
| `./coffee setup` | First-time setup and start |
| `./coffee start` | Start all services |
| `./coffee stop` | Stop services without deleting data |
| `./coffee restart` | Restart app and frontend |
| `./coffee status` | Show service status |
| `./coffee logs` | Follow app and frontend logs |
| `./coffee shell` | Open a shell in the PHP container |
| `./coffee migrate` | Run database migrations |
| `./coffee artisan <args>` | Run an Artisan command |
| `./coffee composer <args>` | Run Composer in PHP 8.3 |
| `./coffee npm <args>` | Run npm in Node.js 20 |
| `./coffee build` | Build production frontend assets |
| `./coffee test` | Run Laravel tests |
| `./coffee reset` | Destructively remove containers and all named volumes (asks for confirmation) |

See [the complete Docker setup guide](docs/DOCKER-SETUP.md) for service details, database connections, persistence, and troubleshooting.

## Local development without Docker

A native workflow is still possible if you maintain compatible local PHP, Composer, Node.js, and MySQL installations. Use a PHP version compatible with the locked Composer dependencies. Docker is recommended to keep project toolchains isolated.

## Production build

```bash
./coffee build
```

Production deployment still requires a separately configured production runtime, secure environment variables, HTTPS, persistent storage, database backups, and release verification. The local Compose stack is not intended to be deployed unchanged as a production stack.

## Verification

GitHub Actions runs the frontend production build, Composer validation, PHP syntax checks, Laravel route registration, database migrations against SQLite, and the existing automated tests. The Docker configuration and command runner are committed but still require first-run validation on a developer machine. MySQL-specific staging verification and full POS, inventory, authorization, and browser end-to-end checks remain release sign-off items.

## Project status

CoffeeOS is in active development. The core dashboard, product catalog, point of sale, order management, inventory, analytics, and business settings are implemented. The project is not yet a production-certified release; see the roadmap and release-readiness notes for outstanding verification work.

## License

MIT. See [LICENSE](LICENSE).
